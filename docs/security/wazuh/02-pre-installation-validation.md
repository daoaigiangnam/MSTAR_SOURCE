# Wazuh Deployment – Pre-installation Validation

- Project: MSTAR Security Monitoring
- Server: `wazuh` (`192.168.100.15/24`)
- Validation status: DNS, time synchronization, package repository connectivity passed. Firewall hardening and storage mount verification remain pending.
- Evidence: Terminal screenshot supplied in the deployment conversation on 2026-12-11.

## 1. Observed results

| Check | Observed result | Assessment |
|---|---|---|
| DNS resolver | systemd-resolved stub mode; DNS server 8.8.8.8 | Passed |
| Wazuh package hostname | `packages.wazuh.com` resolves to IPv6 addresses | Name resolution passed |
| Hostname | `wazuh`; `hostname -f` also returns `wazuh` | Hostname works; no FQDN configured |
| System time | UTC; system clock synchronized | Passed |
| NTP | Active | Passed |
| UFW | Inactive | Hardening required before production exposure |
| Listening services | SSH on TCP/22; systemd-resolved DNS stub listeners | Review passed; SSH access must be preserved during firewall changes |
| APT repositories | Ubuntu Noble, updates, backports and security repositories fetched; package lists read successfully | Passed |

## 2. Security observations

UFW is currently inactive. Before enabling it, explicitly allow the actual SSH management path and verify the rule. Do not enable a deny-incoming firewall without first allowing SSH, or the active administration session may be lost.

The screenshot shows SSH listening on TCP/22. It does not establish the source IP/subnet used by the administrator; confirm the management source before restricting SSH.

The host currently has a short hostname only. Decide whether the dashboard will be accessed by IP or by a DNS FQDN before configuring certificates.

## 3. Outstanding checks

- [ ] Confirm the SSH client source IP and management network.
- [ ] Add and verify the SSH allow rule before enabling UFW.
- [ ] Apply and verify the firewall policy.
- [ ] Re-run `findmnt /` and `findmnt /var` to document mount points and filesystem types (the supplied screenshot does not show their output).
- [ ] Confirm DNS A/AAAA behavior and outbound HTTPS to Wazuh repositories.
- [ ] Decide dashboard access FQDN/IP and TLS approach.

## 4. Current decision

APT metadata refresh completed successfully and NTP is synchronized. Proceed with safe firewall preparation and the remaining checks; do not install Wazuh until these are completed.

---
*Only results visible in the supplied evidence are recorded as observed. Pending items are not represented as completed.*
