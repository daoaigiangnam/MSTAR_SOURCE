# Wazuh Deployment – Infrastructure Assessment

- Project: MSTAR Security Monitoring
- Repository: `daoaigiangnam/MSTAR_SOURCE`
- Branch: `feature/wazuh-security-monitoring`
- Assessment status: Initial infrastructure checks passed; pre-installation checks pending.
- Evidence: Terminal screenshot supplied in the deployment conversation on 2026-12-11.

## 1. Observed server configuration

| Item | Observed value |
|---|---|
| OS | Ubuntu 24.04.2 LTS (Noble) |
| Hostname | wazuh |
| Virtualization | VMware |
| CPU | 8 vCPU, Intel Xeon E5-2609 @ 2.40 GHz |
| Memory | 62 GiB RAM |
| Swap | 8 GiB |
| Architecture | x86_64 |
| Kernel | 6.8.0-155-generic |
| Network interface | ens160 |
| IPv4 address | 192.168.100.15/24 |
| Default gateway | 192.168.100.254 |
| Root filesystem | 1.5 TB total; approximately 1.4 TB available |
| /var filesystem | 208 GB total; approximately 197 GB available |
| Internet reachability | 8.8.8.8 reachable; 0% packet loss in the captured test |

## 2. Initial assessment

The server has sufficient CPU and memory for an initial Wazuh all-in-one deployment and lab validation. The OS and architecture are suitable candidates for proceeding with the installation workflow.

**Storage note:** `/var` is a separate filesystem with approximately 197 GB available. Wazuh Indexer data is expected to consume storage under `/var`; therefore, capacity planning and monitoring must use the `/var` filesystem rather than relying on the larger root filesystem figure.

## 3. Checks still required before installation

- [ ] Confirm DNS resolution and resolver configuration.
- [ ] Confirm system clock and NTP synchronization.
- [ ] Confirm hostname/FQDN and intended access URL.
- [ ] Review listening ports and firewall policy.
- [ ] Confirm outbound package repository connectivity.
- [ ] Confirm intended endpoint count and log retention target.

## 4. Installation decision

**Decision:** Proceed to pre-installation validation. Do not run the Wazuh installer until the outstanding checks above have been reviewed.

## 5. Evidence

The initial terminal screenshot documents the OS, CPU, RAM, filesystems, network configuration, hostname, virtualization platform, kernel, and ICMP connectivity test. The screenshot is retained in the project conversation; it has not been committed as a binary repository asset in this commit.

---
*This document records observed deployment evidence. Values must be revalidated if the server configuration changes.*
