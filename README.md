<h1 align="center">CodeCloudBD Panel</h1>

<h2 align="center">Lightweight and powerful control panel for the modern web — by Codecloud.BD</h2>

<p align="center">Maintained by <a href="https://bdsojib.pro.bd">Sojib Khan / Codecloud.BD</a> with
CodeCloudBD branding: navy/teal modern theme, logo and naming.</p>

## Welcome!

CodeCloudBD Panel is designed to provide administrators an easy to use web and command line interface, enabling them to quickly deploy and manage web domains, mail accounts, DNS zones, and databases from one central dashboard without the hassle of manually deploying and configuring individual components or services.

## Features and Services

- Apache2 and NGINX with PHP-FPM
- Multiple PHP versions
- DNS Server (Bind) with clustering capabilities
- POP/IMAP/SMTP mail services with Anti-Virus, Anti-Spam, and Webmail (ClamAV, SpamAssassin, Sieve, Roundcube)
- MariaDB/MySQL and/or PostgreSQL databases
- Let's Encrypt SSL support with wildcard certificates
- Firewall with brute-force attack detection and IP lists (iptables, fail2ban, and ipset)

## Supported platforms and operating systems

- **Debian:** 13, 12
- **Ubuntu:** 26.04 LTS, 24.04 LTS, 22.04 LTS

**NOTES:**

- CodeCloudBD Panel does not support 32 bit operating systems!
- In combination with OpenVZ 7 or lower there might be issues with DNS and/or firewall. If you use a Virtual Private Server we strongly advise you to use something based on KVM or LXC!

## Installing CodeCloudBD Panel

- **NOTE:** You must install on top of a fresh operating system installation to ensure proper functionality.

### Step 1: Log in

Log in as **root** or a user with super-user privileges, directly from the console or remotely via SSH:

```bash
ssh root@your.server
```

### Step 2: Download

```bash
wget https://raw.githubusercontent.com/sojib316-lab/codecloudbd-panel/main/install/hst-install.sh
```

### Step 3: Run

```bash
bash hst-install.sh
```

> The installer automatically downloads the branded CodeCloudBD `hestia`
> package from this repository's [GitHub Releases](https://github.com/sojib316-lab/codecloudbd-panel/releases/latest)
> (built by the `build-panel.yml` workflow) and installs it locally;
> `hestia-nginx`, `hestia-php` and `hestia-web-terminal` still come from the
> upstream apt repository. The branded package is held (`apt-mark hold hestia`)
> so an upstream upgrade does not overwrite the branding — unhold it if you
> prefer upstream updates. Set `CODECLOUDBD_UPSTREAM=yes` before running the
> installer to use the upstream package instead.

You will receive a welcome email at the address specified during installation (if applicable) and on-screen instructions after the installation is completed to log in and access your server.

### Custom installation

```bash
bash hst-install.sh -h
```

## How to upgrade an existing installation

Automatic Updates are enabled by default on new installations and can be managed from **Server Settings > Updates**. To manually check for and install available updates, use the apt package manager:

```bash
apt-get update
apt-get upgrade
```

## Issues & Support

Please [open an issue](https://github.com/sojib316-lab/codecloudbd-panel/issues) with the troubleshooting steps you have already performed.

## License & attribution

CodeCloudBD Panel is a fork of HestiaCP, licensed under the GNU General Public License v3 (GPL v3); upstream copyright notices are kept intact and this fork is not affiliated with or endorsed by the HestiaCP project.
