<div align="center">

# Pandora: a SAST and DAST lab

**Scan a deliberately vulnerable online shop, then work out which findings are real.**

One script sets up SonarQube, OWASP ZAP, Nessus and two vulnerable apps on your own machine. Free, with no sign-up.

[![Docker Compose](https://img.shields.io/badge/docker-compose-2496ED?logo=docker&logoColor=white)](#quick-start)
[![Step-by-step guide](https://img.shields.io/badge/guide-step%20by%20step-dc2626)](https://sarathg.me/pandora.html?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora)
[![More free labs](https://img.shields.io/badge/more-free%20security%20labs-black)](https://labs.sarathg.me/?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora)

[Quick start](#quick-start) · [Your challenge](#your-challenge) · [Step-by-step guide](https://sarathg.me/pandora.html?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora) · [Troubleshooting](#troubleshooting)

</div>

> [!WARNING]
> DVWA and VulnShop are vulnerable on purpose, and every login here is public. The ports are open to other devices on your network, so use a machine and network you trust, never a public server.

## What you will be able to do

- **Run a static scan (SAST)** with SonarQube and find weak code before it runs.
- **Run a dynamic scan (DAST)** with OWASP ZAP and Nessus against a live app.
- **Compare the two** and explain why each one misses things the other finds.
- **Separate real findings from noise**, which is most of the job in application security.

## Quick start

You need Ubuntu 22.04 or another Debian-based Linux, 6 GB of RAM (8 GB is better), 20 GB of free disk and an internet connection.

```bash
git clone https://github.com/secretguard/SASTandDAST.git
cd SASTandDAST
sudo bash student-setup.sh
```

Run it with `sudo` from your own account, not while signed in as root. The script installs Docker if you need it, adjusts one kernel setting for SonarQube, and starts everything. The first run downloads about 2 GB.

Then check that it is all up. SonarQube can take 2 to 3 minutes to start.

```bash
bash healthcheck.sh
```

| Service | What it is | Address | Sign in |
|---|---|---|---|
| SonarQube | Static scanner | http://localhost:9000 | `admin` / `admin`, then set a new password |
| OWASP ZAP | Dynamic scanner | http://localhost:8090, or the ZAP desktop app | API key `lab-api-key-2024` |
| Nessus | Infrastructure scanner | https://localhost:8834 | `admin` / `admin123` if asked |
| DVWA | Vulnerable app | http://localhost:8888 | `admin` / `password` |
| VulnShop | Vulnerable online shop | http://localhost:4040 | `alice@example.com` / `password123` |

VulnShop also has a second customer, `bob@example.com` / `password123`, and an admin, `admin@vulnshop.local` / `admin123`. The first time you sign in to DVWA, click **Create / Reset Database** and sign in again. Nessus needs a free [activation code](https://www.tenable.com/products/nessus/nessus-essentials) and 15 to 30 minutes to download its plugins.

## Your challenge

VulnShop has **ten planted weaknesses**. Find them in this order:

1. Scan the VulnShop source code with SonarQube. Write down what it reports.
2. Scan the running shop with ZAP. Write down what it reports.
3. Put the two lists side by side. What did only one tool find?
4. Sign in as Alice and test by hand. **Five of the ten got past both SonarQube and ZAP in a test run.** One of them shows you another customer's details. Can you find it, and explain why a tool can't?

When you have your own list, **[compare it with the full results on the lab page](https://sarathg.me/pandora.html?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora#matrix)**. The same page walks through each scan step by step.

To start the static scan, create a token in SonarQube (My Account → Security → Generate Token), then run this from the `SASTandDAST` folder:

```bash
docker run --rm \
  --network sastanddast_default \
  -v "$(pwd)/vulnshop:/usr/src" \
  sonarsource/sonar-scanner-cli \
  -Dsonar.projectKey=vulnshop \
  -Dsonar.sources=/usr/src \
  -Dsonar.host.url=http://sonarqube:9000 \
  -Dsonar.token=<your-token>
```

If you downloaded the ZIP instead of cloning, the network is `sastanddast-main_default`.

## Manage the lab

| Action | Command |
|---|---|
| Start | `docker compose up -d` |
| Stop, and keep your data | `docker compose down` |
| Check health | `bash healthcheck.sh` |
| Restart anything unhealthy | `bash healthcheck.sh --fix` |
| See one service's logs | `docker compose logs -f vulnshop` |
| Rebuild VulnShop after changing its code | `docker compose up -d --build vulnshop` |
| Delete everything and start again | `docker compose down -v && docker compose up -d` |

## Troubleshooting

| Problem | Fix |
|---|---|
| SonarQube shows 503 | Wait 2 to 3 minutes while it starts |
| SonarQube keeps restarting | Run `sysctl vm.max_map_count`. It should be at least 524288. Run `sudo bash student-setup.sh` to set it. |
| VulnShop does not load | It is usually waiting for its database. Check `docker compose logs vulnshop`. |
| DVWA sign-in fails | Run `docker compose restart dvwa` |
| Nessus is blank or shows 503 | Normal while plugins download. Check `docker compose logs nessus`. |
| A port is already in use | Change the port in `.env`, then run `docker compose up -d` |

## Where to go next

- **Learn to test APIs:** [free API security lab](https://sarathg.me/shopeasy.html?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora)
- **Learn to write findings up:** [a sample finding, reviewed and corrected](https://sarathg.me/sample-review/?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora)
- **Moving into AppSec from development or QA:** [a practical guide](https://sarathg.me/blog/developer-qa-to-appsec.html?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora)
- **Want your work reviewed 1:1?** See the [12-week web application security programme](https://sarathg.me/programme/?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora)

Test only this lab, or systems you have written permission to test.

## Author

Built by [Sarath G](https://sarathg.me/?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora), application security consultant and trainer. Stuck, or not sure what to learn next? [Book a free 15-minute call](https://meet.sarathg.me/?type=scoping&focus=1&utm_source=github&utm_medium=referral&utm_campaign=readme-pandora).

Found a bug? [Open an issue](https://github.com/secretguard/SASTandDAST/issues).
