# Wazuh Deployment – Clean Host Check and Installation Assistant Download

- Host: `wazuh` (`192.168.100.15`)
- Target: All-in-one deployment
- Installer channel: Wazuh 4.14
- Status: Clean-host checks passed; installation assistant downloaded. Installer execution is pending.
- Evidence: Terminal output supplied in the deployment conversation on 2026-12-11.

## 1. Clean-host verification

The following checks returned no matching installed packages, services, or listeners on the queried ports:

- Installed packages matching `wazuh`, `opensearch`, or `filebeat`.
- Services matching `wazuh`, `opensearch`, or `filebeat`.
- Listeners on TCP ports 443, 1514, 1515, 1516, 55000, and 9200.

The `/var` filesystem reported 208 GB total, 434 MB used, and 197 GB available at the time of the check. `curl` version 8.5.0 is installed.

## 2. Installation assistant download

Command executed:

```bash
cd /root
curl -fLO https://packages.wazuh.com/4.14/wazuh-install.sh
ls -lh wazuh-install.sh
```

Observed file:

- Path: `/root/wazuh-install.sh`
- Displayed size: 212 KB (211 KB transferred)
- URL host: `packages.wazuh.com`
- Installer has not yet been executed.

## 3. Official installation method

Wazuh Quickstart documentation describes downloading the 4.14 installation assistant and running:

```bash
bash ./wazuh-install.sh -a
```

The `-a` option performs an all-in-one installation of the central components on one host. See the official [Wazuh Quickstart](https://documentation.wazuh.com/current/quickstart.html).

## 4. Pre-execution validation

Before execution, validate shell syntax and inspect the script header:

```bash
bash -n /root/wazuh-install.sh
head -n 25 /root/wazuh-install.sh
```

If syntax validation returns no output and no error, proceed with the documented command:

```bash
bash /root/wazuh-install.sh -a
```

Do not interrupt the installation while packages are being installed/configured. Capture the complete final summary, but redact credentials before sharing or committing evidence.

## 5. Security and access notes

- UFW was still inactive at the last observed check. Do not enable it until the final service ports and trusted source networks have been defined.
- Do not expose the Indexer (TCP/9200) or Wazuh API (TCP/55000) to untrusted networks.
- The installer generates credentials and certificates. Treat `wazuh-install-files.tar` and all generated passwords as secrets; do not commit them to Git.
- Dashboard access is expected over HTTPS TCP/443 after successful installation.

---
*The assistant download is confirmed; installation success is not claimed until the installer completes and services are verified.*
