# PRE-03 — IT Infrastructure Assessment

**Owner:** Technical Lead | **Approver:** Service Manager | **Records:** FRM-003, FRM-008

## Purpose
Assess the customer's environment sufficiently to price, design, transition and safely operate the proposed service.

## Assessment domains
- Sites, WAN/Internet, circuits, routers, switches, firewalls, Wi-Fi, VLANs and IP plan.
- Compute, virtualization, operating systems, storage, NAS/SAN and capacity.
- Applications, databases, integrations, certificates, DNS, domains and identity.
- Endpoints, mobile, endpoint management, patching and software inventory.
- Cloud/SaaS tenants, subscriptions, licenses, backup and retention.
- Security controls, MFA, privileged access, EDR, logging, vulnerability exposure and incident history.
- Backup coverage, restore evidence, DR strategy, RPO/RTO and dependencies.
- Suppliers, warranties, support contracts, lifecycle, end-of-support and renewal dates.
- Existing documentation quality, monitoring coverage and known operational debt.

## Workflow
1. Agree assessment authorization, boundaries, methods, windows and data-handling rules.
2. Collect customer-provided inventories and documents.
3. Perform approved interviews and non-disruptive discovery; intrusive tests require explicit authorization.
4. Validate critical assets and dependencies with system owners.
5. Assess capacity, lifecycle, supportability, security, resilience and observability.
6. Classify findings by severity, business impact, likelihood, evidence and confidence.
7. Identify remediation needed before onboarding versus accepted residual risk.
8. Estimate effort, tooling, staffing and third-party dependencies.
9. Review findings with customer; obtain acknowledgement of limitations and unresolved gaps.

## Controls
- No scanning, penetration testing, credential testing or configuration change without written authorization and agreed scope.
- Protect assessment exports; minimize sensitive data and redact secrets.
- Record unknowns as unknowns, not assumed healthy.
- Critical security or resilience gaps are escalated before commercial commitment.

## Outputs
Current-state report, architecture/dependency diagrams, asset baseline, risk/gap register, remediation recommendations and transition prerequisites.

## KPI
Critical assets inventoried; critical findings with treatment owner; assessment assumptions later disproven.