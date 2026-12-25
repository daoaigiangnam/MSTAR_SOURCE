# Wazuh Deployment – Dashboard Service Diagnosis (Initial)

- Host: `wazuh`
- Wazuh server reported by `wazuh-control info`: `v4.14.11`, revision `rc2`, type `server`.
- Dashboard package: `4.14.11-1` (from prior package inventory).
- Status: Dashboard unit exists but is inactive; no journal entries were returned. Indexer HTTPS endpoint responds with HTTP 401. Manager and agent communication/API listeners are present.
- Evidence: Terminal output supplied in the deployment conversation on 2026-12-25.

## 1. Dashboard systemd state

- Unit: `/etc/systemd/system/wazuh-dashboard.service`
- Unit state: loaded, disabled, inactive (dead).
- Service definition uses user/group `wazuh-dashboard`, starts `/usr/share/wazuh-dashboard/bin/opensearch-dashboards`, and has `Restart=always`.
- `journalctl -u wazuh-dashboard -n 100` returned `-- No entries --`.

No evidence yet shows that the Dashboard service has been started and failed. The absence of journal entries is consistent with no recorded start attempt, but does not prove the cause.

## 2. Listener observations

| Port | Listener | Interpretation |
|---|---|---|
| TCP/1514 | `wazuh-remoted` on 0.0.0.0 | Agent event transport listener |
| TCP/1515 | `wazuh-authd` on 0.0.0.0 | Agent enrollment listener |
| TCP/55000 | Wazuh API on 0.0.0.0 and IPv6 any | API listener; exposure must be restricted by firewall/network policy |
| TCP/9200 | Java/Indexer bound to loopback 127.0.0.1 | Indexer is not listening on external interfaces in this observed state |
| TCP/443 | No listener shown | Dashboard HTTPS endpoint not currently available |

## 3. Indexer check

Request to `https://127.0.0.1:9200/` returned HTTP 401. This confirms the HTTPS endpoint responded and requested authentication. It does not by itself prove cluster health or successful Manager/Filebeat indexing.

## 4. Safe next diagnostics

Do not reinstall, overwrite, delete files, or change permissions yet. Run:

```bash
echo "===== DASHBOARD PACKAGE FILES ====="
dpkg -L wazuh-dashboard | head -80

echo "===== DASHBOARD CONFIG FILES ====="
ls -lah /etc/wazuh-dashboard/
grep -nE '^(server.host|server.port|opensearch.hosts|opensearch.ssl|server.ssl)' /etc/wazuh-dashboard/opensearch_dashboards.yml 2>/dev/null

echo "===== DASHBOARD USER ====="
id wazuh-dashboard

echo "===== DASHBOARD LOG DIRECTORY ====="
ls -lah /var/log/wazuh-dashboard/ 2>&1

echo "===== DASHBOARD CERTIFICATE REFERENCES ====="
grep -nE 'ssl|cert|key|pem|p12' /etc/wazuh-dashboard/opensearch_dashboards.yml 2>/dev/null

echo "===== UNIT AND PACKAGE STATUS ====="
systemctl is-enabled wazuh-dashboard
dpkg -V wazuh-dashboard
```

Review configuration output for passwords, tokens, private key paths, or secrets before sharing. Do not print private key contents.

## 5. Next controlled action

Once configuration, user, certificate paths, and package integrity are reviewed, attempt a controlled Dashboard start with `systemctl start wazuh-dashboard`, then immediately inspect `systemctl status`, `journalctl`, and the Dashboard log. Do not enable it at boot until it starts successfully and connectivity is validated.

---
*This is an initial diagnosis only. Dashboard recovery is not yet complete.*
