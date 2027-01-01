#!/bin/bash
###############################################################################
# SASTandDAST Lab — Health Check (Docker Edition)
# Author: Sarath G | www.sarathg.me
#
# Usage:
#   bash healthcheck.sh          # check VulnShop, SonarQube, ZAP, and any
#                                # optional service you have started
#   bash healthcheck.sh --fix    # restart unhealthy containers
#   bash healthcheck.sh --logs   # show recent logs for failing containers
###############################################################################

set -uo pipefail

RED='\033[0;31m'; GREEN='\033[0;32m'; YELLOW='\033[1;33m'
BLUE='\033[0;34m'; BOLD='\033[1m'; NC='\033[0m'

PASS_SYM="✓"; FAIL_SYM="✗"; WARN_SYM="⚠"
PASS_COUNT=0; FAIL_COUNT=0; WARN_COUNT=0
FAILED_CONTAINERS=()

pass()    { echo -e "  ${GREEN}${PASS_SYM} PASS${NC}  $1"; ((PASS_COUNT++)); }
fail()    { echo -e "  ${RED}${FAIL_SYM} FAIL${NC}  $1"; ((FAIL_COUNT++)); FAILED_CONTAINERS+=("${2:-}"); }
warn()    { echo -e "  ${YELLOW}${WARN_SYM} WARN${NC}  $1"; ((WARN_COUNT++)); }
info()    { echo -e "  ${BLUE}ℹ${NC}  $1"; }
section() {
  echo ""
  echo -e "${BOLD}${BLUE}══════════════════════════════════════════════════════${NC}"
  echo -e "${BOLD}${BLUE}  $1${NC}"
  echo -e "${BOLD}${BLUE}══════════════════════════════════════════════════════${NC}"
}

# ── Argument parsing ──────────────────────────────────────────────────────────
MODE="check"
for arg in "${@:-}"; do
  case "$arg" in
    --fix)  MODE="fix"  ;;
    --logs) MODE="logs" ;;
    --help|-h)
      echo "Usage: bash healthcheck.sh [--fix|--logs]"
      echo "  (no flag)  Check container and service health"
      echo "  --fix      Restart unhealthy containers"
      echo "  --logs     Show recent logs for failing containers"
      exit 0 ;;
  esac
done

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

# Read a setting from .env, or use the lab's default
setting() {
  local value=""
  [[ -f "$SCRIPT_DIR/.env" ]] && value=$(sed -n "s/^$1=//p" "$SCRIPT_DIR/.env" | tail -1 | tr -d '\r"')
  echo "${value:-$2}"
}
SHOP_URL="http://localhost:$(setting VULNSHOP_PORT 5004)"
DVWA_URL="http://localhost:$(setting DVWA_PORT 5006)"
SONAR_URL="http://localhost:$(setting SONARQUBE_PORT 5007)"
ZAP_URL="http://localhost:$(setting ZAP_PORT 5008)"
NESSUS_URL="https://localhost:$(setting NESSUS_PORT 8834)"
ZAP_KEY=$(setting ZAP_API_KEY lab-api-key-2024)

exists() { docker container inspect "$1" &>/dev/null; }

echo ""
echo -e "${BOLD}╔══════════════════════════════════════════════════════════════╗${NC}"
echo -e "${BOLD}║   SASTandDAST Lab — Health Check                            ║${NC}"
echo -e "${BOLD}║   Sarath G | www.sarathg.me                                 ║${NC}"
echo -e "${BOLD}╚══════════════════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "  Mode:  ${BOLD}$MODE${NC}"

###############################################################################
# Docker check
###############################################################################
section "DOCKER"

if ! command -v docker &>/dev/null; then
  echo -e "  ${RED}${FAIL_SYM} FAIL${NC}  Docker not installed — run: sudo bash student-setup.sh"
  exit 1
fi
pass "Docker installed: $(docker --version | cut -d' ' -f3 | tr -d ',')"

if ! docker info &>/dev/null; then
  echo -e "  ${RED}${FAIL_SYM} FAIL${NC}  Docker daemon not running"
  echo "  Fix: sudo systemctl start docker"
  exit 1
fi
pass "Docker daemon: running"

if ! docker compose version &>/dev/null; then
  fail "docker compose plugin not available" ""
else
  pass "Docker Compose: $(docker compose version --short)"
fi

# ── Check compose project is up ───────────────────────────────────────────────
cd "$SCRIPT_DIR"
RUNNING=$(docker compose ps --services --filter status=running 2>/dev/null | wc -l)
TOTAL=$(docker compose ps --services 2>/dev/null | wc -l)
if [[ "$TOTAL" -eq 0 ]]; then
  warn "No containers found. Run: docker compose up -d --build"
else
  info "$RUNNING / $TOTAL services running"
fi

###############################################################################
# check_container <name> <url> <grep_pattern> <friendly_url>
###############################################################################
check_container() {
  local name="$1"
  local url="${2:-}"
  local pattern="${3:-}"
  local friendly="${4:-$url}"

  local status
  status=$(docker container inspect --format='{{.State.Status}}' "$name" 2>/dev/null || echo "not_found")
  local health
  health=$(docker container inspect --format='{{if .State.Health}}{{.State.Health.Status}}{{else}}none{{end}}' "$name" 2>/dev/null || echo "unknown")

  if [[ "$status" = "not_found" ]]; then
    fail "Container $name: not found" "$name"
    return
  fi

  if [[ "$status" != "running" ]]; then
    fail "Container $name: $status" "$name"
    return
  fi

  if [[ "$health" = "unhealthy" ]]; then
    warn "Container $name: running but UNHEALTHY"
    FAILED_CONTAINERS+=("$name")
  else
    pass "Container $name: $status${health:+ ($health)}"
  fi

  if [[ -z "$url" ]]; then return; fi

  local code
  code=$(curl -sk -o /dev/null -w "%{http_code}" --max-time 8 "$url" 2>/dev/null)
  if [[ "$code" = "000" ]]; then
    warn "$name HTTP: not responding yet (may still be starting)"
  elif [[ -n "$pattern" ]]; then
    local body
    body=$(curl -sk --max-time 8 "$url" 2>/dev/null || echo "")
    if echo "$body" | grep -qi "$pattern"; then
      pass "$name HTTP $code — $friendly"
    else
      warn "$name HTTP $code — content check failed (still starting?)"
    fi
  else
    if [[ "$code" =~ ^[23] ]]; then
      pass "$name HTTP $code — $friendly"
    else
      warn "$name HTTP $code — $friendly"
    fi
  fi
}

###############################################################################
# Lab checks
###############################################################################
section "TARGET: VulnShop"
check_container "vulnshop-db" "" "" ""
check_container "vulnshop" "$SHOP_URL/products" "VulnShop" "$SHOP_URL"

section "STATIC SCANNER: SonarQube"
if exists sonarqube; then
  check_container "sonar-db" "" "" ""
  check_container "sonarqube" "$SONAR_URL/api/system/status" '"status":"UP"' "$SONAR_URL"
else
  info "Not started. Add it with: docker compose up -d sonarqube"
fi

section "DYNAMIC SCANNER: ZAP"
if exists zap; then
  check_container "zap" "$ZAP_URL/JSON/core/view/version/?apikey=$ZAP_KEY" "version" "$ZAP_URL"
else
  info "Not started. Add it with: docker compose up -d zap"
fi

section "OPTIONAL: DVWA and Nessus"
if exists dvwa; then
  check_container "dvwa-db" "" "" ""
  check_container "dvwa" "$DVWA_URL/login.php" "Login" "$DVWA_URL"
else
  info "DVWA not started. Add it with: docker compose up -d dvwa"
fi
if exists nessus; then
  # Nessus answers with an error page while it downloads plugins (15-30 min)
  check_container "nessus" "$NESSUS_URL" "" "$NESSUS_URL"
else
  info "Nessus not started. Add it with: docker compose up -d nessus"
fi

###############################################################################
# Summary
###############################################################################
section "SUMMARY"
echo ""
echo -e "  ${GREEN}${PASS_SYM} PASS${NC}  $PASS_COUNT"
echo -e "  ${RED}${FAIL_SYM} FAIL${NC}  $FAIL_COUNT"
echo -e "  ${YELLOW}${WARN_SYM} WARN${NC}  $WARN_COUNT"
echo ""

if [[ "$FAIL_COUNT" -eq 0 && "$WARN_COUNT" -eq 0 ]]; then
  echo -e "${GREEN}${BOLD}All services healthy!${NC}"
  echo ""
  echo -e "  VulnShop:   $SHOP_URL    alice@example.com / password123"
  exists sonarqube && echo -e "  SonarQube:  $SONAR_URL    admin / admin, unless you changed it"
  exists zap       && echo -e "  ZAP API:    $ZAP_URL    key: $ZAP_KEY"
  exists dvwa      && echo -e "  DVWA:       $DVWA_URL    admin / password"
  exists nessus    && echo -e "  Nessus:     $NESSUS_URL"
elif [[ "${#FAILED_CONTAINERS[@]}" -gt 0 ]]; then
  echo -e "${YELLOW}${BOLD}Some containers need attention.${NC}"
  echo ""
  case "$MODE" in
    fix)
      echo -e "  ${BOLD}Restarting failing containers...${NC}"
      for c in "${FAILED_CONTAINERS[@]}"; do
        [[ -z "$c" ]] && continue
        echo "  Restarting: $c"
        if exists "$c"; then
          docker compose restart "$c" 2>/dev/null || true
        else
          docker compose up -d "$c" || true
        fi
      done
      echo ""
      echo "  Waiting 15s then re-checking..."
      sleep 15
      exec bash "${BASH_SOURCE[0]}"
      ;;
    logs)
      for c in "${FAILED_CONTAINERS[@]}"; do
        [[ -z "$c" ]] && continue
        echo -e "\n  ${BOLD}=== Logs: $c (last 30 lines) ===${NC}"
        docker compose logs --tail=30 "$c" 2>/dev/null || true
      done
      ;;
    *)
      echo "  Quick fixes:"
      echo "  • Restart a service:      docker compose restart <name>"
      echo "  • Auto-restart failing:   bash healthcheck.sh --fix"
      echo "  • View logs:              bash healthcheck.sh --logs"
      echo "  • Full restart:           docker compose down, then docker compose up -d"
      echo "  • Rebuild VulnShop:       docker compose up -d --build vulnshop"
      ;;
  esac
else
  echo -e "${YELLOW}${BOLD}Something is still starting.${NC} Wait 2 to 3 minutes and run this again."
fi
echo ""
