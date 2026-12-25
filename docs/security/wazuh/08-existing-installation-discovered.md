# Wazuh Deployment – Existing Installation Discovered

- Host: `wazuh`
- Installed Wazuh packages: 4.14.11-1
- Filebeat package: 7.10.2-2
- Status: Existing installation confirmed. Manager and Indexer are running; Filebeat is running; Dashboard service is installed but inactive.
- Installer command attempted: `bash ./wazuh-install.sh -a`
- Installer result: Refused to proceed because all four components are already installed.
- Destructive overwrite was not used.

## 1. Package state observed

| Package | Version | dpkg status |
|---|---|---|
| `wazuh-manager` | 4.14.11-1 | install ok installed |
| `wazuh-indexer` | 4.14.11-1 | install ok installed |
| `wazuh-dashboard` | 4.14.11-1 | install ok installed |
| `filebeat` | 7.10.2-2 | install ok installed |

The package database reports `wazuh-agent` and `wazuh-api` as not installed. No standalone `opensearch` package is present; Wazuh Indexer bundles OpenSearch components.

## 2. Service state observed

| Service | State |
|---|---|
| `wazuh-manager` | active (running) |
| `wazuh-indexer` | active (running) |
| `wazuh-dashboard` | inactive (dead), unit disabled |
| `filebeat` | active (running) |

Observed process memory at capture time: Manager approximately 1.8 GiB; Indexer approximately 1.6 GiB; Filebeat approximately 52 MiB. Indexer JVM heap arguments shown as `-Xms1024m -Xmx1024m`.

## 3. Interpretation

This is not a clean host. An existing Wazuh 4.14.11 installation is present. The Manager and Indexer processes are running, but the Dashboard service is inactive. The prior pre-installation check was inconsistent with this later package inventory; the earlier check should not be treated as proof that the host was clean.

The installer did not perform a new installation. It stopped after detecting existing components. No overwrite, purge, or data deletion was performed.

## 4. Safety decision

Do not run `wazuh-install.sh -o`, purge packages, remove directories, or reinstall. First determine whether the existing installation is usable and recover the Dashboard service without destroying data.

## 5. Read-only/low-risk diagnostics next

Run the following and review outputs before making configuration changes:

```bash
echo "===== DASHBOARD UNIT ====="
systemctl cat wazuh-dashboard
systemctl status wazuh-dashboard --no-pager -l

echo "===== DASHBOARD LOGS ====="
journalctl -u wazuh-dashboard -n 100 --no-pager

echo "===== WAZUH COMPONENT VERSIONS ====="
/var/ossec/bin/wazuh-control info

echo "===== LISTENERS ====="
ss -lntp | grep -E ':(443|55000|1514|1515|9200)\\b' || true

echo "===== INDEXER LOCAL API ====="
curl -k -sS -o /tmp/wazuh-indexer-health.json -w 'HTTP %{http_code}\\n' https://127.0.0.1:9200/
```

The Indexer API request may return HTTP 401 without credentials; that still confirms the HTTPS endpoint responds. Do not put credentials in shared terminal output. If needed, perform authenticated health checks locally using a secure prompt or protected configuration.

## 6. Next decision

Inspect Dashboard unit/logs, endpoint listeners, and Indexer response. Then repair/start the existing Dashboard if configuration and dependencies are healthy. Only consider a clean rebuild if the owner explicitly confirms all existing configuration and data can be discarded after backup.

---
*Current project status: existing Wazuh installation found; dashboard recovery and end-to-end validation pending. No new installation success is claimed.*
