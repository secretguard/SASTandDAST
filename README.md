<div align="center">

# Pandora: a SAST and DAST lab

**Test VulnShop, a deliberately vulnerable online shop, then work out which scanner findings are real.**

VulnShop runs on your own computer with SonarQube and ZAP beside it. One command starts all three on Windows, Mac or Linux. Free, with no sign-up.

VulnShop is listed in the [OWASP Vulnerable Web Applications Directory](https://vwad.owasp.org/app/vulnshop/).

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![Docker Compose](https://img.shields.io/badge/docker-compose-2496ED?logo=docker&logoColor=white)](#quick-start)
[![Step-by-step guide](https://img.shields.io/badge/guide-step%20by%20step-dc2626)](https://sarathg.me/pandora.html?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora)
[![More free labs](https://img.shields.io/badge/more-free%20security%20labs-black)](https://labs.sarathg.me/?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora)

[VulnShop](#vulnshop-the-target) · [Quick start](#quick-start) · [Your challenge](#your-challenge) · [Optional extras](#optional-extras) · [Step-by-step guide](https://sarathg.me/pandora.html?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora) · [Troubleshooting](#troubleshooting)

</div>

> [!WARNING]
> VulnShop is vulnerable on purpose, and every login here is public. Run it only on a computer you trust, never on a public server. The lab binds its ports to `127.0.0.1`, so only your own machine can reach it.

## VulnShop, the target

![VulnShop home page, an online store with a search box, a cart and product categories](docs/images/vulnshop.png)

VulnShop is a small online shop built with Laravel 10, PHP 8.1 and MariaDB. Customers register, browse and review products, fill a cart, place orders and edit a profile. It has **ten planted weaknesses**, the kind that turn up in real code reviews, and all of its source code is in [`vulnshop/`](vulnshop) for you to read.

Sample accounts, products and orders are ready when it starts:

| Email | Password | Role |
|---|---|---|
| `alice@example.com` | `password123` | customer |
| `bob@example.com` | `password123` | customer |
| `admin@vulnshop.local` | `admin123` | admin |

Use it as a target for scanners, for manual testing or for code review practice.

## What you will be able to do

- **Run a static scan (SAST)** with SonarQube and find weak code before it runs.
- **Run a dynamic scan (DAST)** with ZAP against a live app.
- **Compare the two** and explain why each one misses things the other finds.
- **Separate real findings from noise**, which is most of the job in application security.

## Quick start

You need [Docker](https://docs.docker.com/get-started/get-docker/) with Docker Compose, 6 GB of free RAM and 15 GB of free disk. The first run downloads about 3 GB.

```bash
git clone https://github.com/secretguard/pandora.git
cd pandora
docker compose up -d --build
```

The commands are the same in PowerShell, on a Mac and on Linux. SonarQube takes 2 to 3 minutes to start. Run `docker compose ps` to see when everything is healthy.

| Service | What it is | Address | Sign in |
|---|---|---|---|
| VulnShop | The target | http://localhost:5004 | See the accounts above |
| SonarQube | Static scanner | http://localhost:5007 | `admin` / `admin`, then set a new password |
| ZAP (formerly OWASP ZAP) | Dynamic scanner, for scripts | http://localhost:5008 | API key `lab-api-key-2024` |

To scan with ZAP's own window, install [ZAP desktop](https://www.zaproxy.org/download/) as well.

**Only want the shop?** This starts VulnShop and its database, and needs far less memory and disk:

```bash
docker compose up -d --build vulnshop
```

### Ubuntu and Debian: one script

No Docker yet? This script installs Docker and ZAP desktop, starts the lab and checks it. Run it with `sudo` from your own account, not while signed in as root.

```bash
sudo bash student-setup.sh
```

## Your challenge

Find VulnShop's ten weaknesses in this order:

1. Scan the VulnShop source code with SonarQube. Write down what it reports.
2. Scan the running shop with ZAP. Write down what it reports.
3. Put the two lists side by side. What did only one tool find?
4. Sign in as Alice and test by hand. **Five of the ten got past both SonarQube and ZAP in a test run.** One of them shows you another customer's details. Can you find it, and explain why a tool can't?

When you have your own list, **[compare it with the full results on the lab page](https://sarathg.me/pandora.html?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora#matrix)**. The same page walks through each scan step by step.

To start the static scan, create a token in SonarQube (My Account → Security → Generate Token), then run this from the `pandora` folder with your token in place of `YOUR_TOKEN`:

```bash
docker compose run --rm -e SONAR_TOKEN=YOUR_TOKEN scan
```

## Optional extras

Neither of these starts by default. Add one when you want it:

| Extra | What it is | Start it | Address | Sign in |
|---|---|---|---|---|
| DVWA | A second vulnerable app, with one page per weakness | `docker compose up -d dvwa` | http://localhost:5006 | `admin` / `password` |
| Nessus | An infrastructure scanner | `docker compose up -d nessus` | https://localhost:8834 | `admin` / `admin123` if asked |

**DVWA:** the first time you sign in, click **Create / Reset Database** and sign in again. The security level starts at low.

**Nessus:** it needs a free [activation code](https://www.tenable.com/products/nessus/nessus-essentials) and 15 to 30 minutes to download its plugins. Your browser warns about the certificate because Nessus makes its own.

## Manage the lab

| Action | Command |
|---|---|
| Start | `docker compose up -d` |
| See what is running | `docker compose ps` |
| Stop everything, and keep your data | `docker compose --profile "*" down` |
| See one service's logs | `docker compose logs -f vulnshop` |
| Rebuild VulnShop after changing its code | `docker compose up -d --build vulnshop` |
| Delete everything, including your data | `docker compose --profile "*" down -v` |

The `--profile "*"` part makes sure DVWA and Nessus stop too. On Linux or a Mac, `bash healthcheck.sh` checks each service, and `bash healthcheck.sh --fix` restarts anything unhealthy.

**Updating from an older copy, with VulnShop on port 4040?** Run `git pull`, then `docker compose --profile "*" down`. If the folder has a `.env` file, it still holds the old ports: delete it, or copy the new ports in from `.env.example`. Then start the lab again.

## Troubleshooting

| Problem | Fix |
|---|---|
| SonarQube shows 503 | Wait 2 to 3 minutes while it starts |
| SonarQube keeps restarting | It often needs more memory. In Docker Desktop, give Docker at least 6 GB under Settings → Resources. |
| `Cannot connect to the Docker daemon` | Start Docker Desktop, or run `sudo systemctl start docker` on Linux. |
| VulnShop does not load | It is usually waiting for its database. Check `docker compose logs vulnshop`. |
| DVWA sign-in fails | Run `docker compose restart dvwa` |
| Nessus is blank or shows 503 | Normal while plugins download. Check `docker compose logs nessus`. |
| A container name is already in use | An older copy of the lab is still there. In its folder, run `docker compose --profile "*" down`, then start this one. If you already updated that folder, run `docker rm -f vulnshop vulnshop-db sonarqube sonar-db zap` instead. |
| A port is already in use | Copy `.env.example` to `.env`, change the port there, then run `docker compose up -d` |

## Where to go next

- **Learn to test APIs:** [free API security lab](https://sarathg.me/midas.html?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora)
- **Learn to write findings up:** [a sample finding, reviewed and corrected](https://sarathg.me/sample-review/?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora)
- **Moving into AppSec from development or QA:** [a practical guide](https://sarathg.me/blog/developer-qa-to-appsec.html?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora)
- **Want your work reviewed 1:1?** See the [12-week web application security programme](https://sarathg.me/programme/?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora)

Test only this lab, or systems you have written permission to test.

## Author and licence

Built by [Sarath G](https://sarathg.me/?utm_source=github&utm_medium=referral&utm_campaign=readme-pandora), application security consultant and trainer. Stuck, or not sure what to learn next? [Book a free 15-minute call](https://meet.sarathg.me/?type=scoping&focus=1&utm_source=github&utm_medium=referral&utm_campaign=readme-pandora).

Found a bug? [Open an issue](https://github.com/secretguard/pandora/issues).

VulnShop and the lab files are released under the [MIT License](LICENSE). SonarQube, ZAP, DVWA and Nessus are separate projects under their own licences.
