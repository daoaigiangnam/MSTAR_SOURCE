# IT Outsourcing & Managed Services Operating Policy

**Policy ID:** MSTAR-ITOS-POL-001 | **Version:** 1.0.0 | **Status:** Draft

## 1. Policy statement

All outsourced and managed IT services shall be planned, authorized, delivered, measured and exited through documented controls. Contract scope, customer authorization, security requirements and evidence requirements are mandatory operating constraints.

## 2. Scope

Applies to employees, contractors, subcontractors and approved suppliers delivering or supporting:
- service desk and end-user support;
- server, storage, virtualization, backup and cloud;
- network, firewall, Wi-Fi, connectivity and telecommunications;
- identity, endpoint, email and collaboration services;
- monitoring, maintenance, cybersecurity and security administration;
- onsite support and third-party coordination.

Customer contracts and applicable law take precedence where they impose stricter obligations. No procedure may weaken a contractual or legal requirement.

## 3. Non-negotiable principles

1. **Contract-first:** no work outside the approved scope without documented authorization and commercial treatment.
2. **Customer authorization:** actions affecting customer systems, data, service or cost require the authorized customer approver, except defined emergency actions.
3. **One authoritative record:** every service activity is traceable in the designated ITSM or approved record system.
4. **Least privilege:** unique identities, MFA, role-based access, time-bound privilege and audited use are required where technically supported.
5. **No shared personal credentials:** credentials must not be stored in personal email, chat, spreadsheets or source code.
6. **Segregation of duties:** requester, approver and implementer must be separated for high-risk changes where practicable.
7. **Evidence-based closure:** a task is complete only when required technical results, customer confirmation and records are present.
8. **Resilience:** critical service responsibilities must have a named primary and backup; runbooks must be usable by another qualified engineer.
9. **Secure data handling:** customer information is accessed, stored, transferred and disposed of only through approved methods.
10. **Continuous improvement:** recurring incidents, SLA misses, audit findings and customer feedback must be evaluated for systemic action.

## 4. Authority and accountability

- Management approves policy, risk acceptance, service portfolio, resource commitments and material exceptions.
- Service Manager owns end-to-end service performance and customer service governance.
- Process Owner maintains the process, controls, KPIs and training.
- Technical Lead approves technical approach within delegated authority.
- Engineer executes authorized work and records evidence.
- Account Manager owns commercial relationship and coordinates contract changes.
- Customer Service Owner authorizes customer-side decisions and acceptance.
- Security / Privacy Owner advises on security incidents, access, data handling and retention.

A RACI is mandatory for each process. Job titles may be combined in a small team, but incompatible approval and execution duties must be compensated by independent review.

## 5. Required controls

### 5.1 Customer and contract controls
- Maintain a customer master record and unique customer identifier.
- Maintain signed contract, scope, service catalog, SLA, exclusions, hours, locations, dependencies and authorized contacts.
- Record assumptions, customer responsibilities, third-party dependencies and known risks.
- Route scope changes through impact assessment and written approval.

### 5.2 Service operations controls
- Record all incidents, requests, problems and changes.
- Assign category, impact, urgency, priority, owner and timestamps.
- Monitor SLA clocks and escalate before breach.
- Record meaningful updates and customer communications.
- Require implementation and validation evidence before closure.
- Review recurring incidents and unresolved risks.

### 5.3 Change controls
- Classify standard, normal and emergency changes.
- Assess impact, risk, outage, security, dependencies, test and rollback.
- Obtain customer authorization and internal approval according to risk.
- Schedule, communicate, implement, validate and close.
- Perform post-implementation review for failed, emergency and high-risk changes.

### 5.4 Security and access controls
- Use named user identities and MFA for privileged access where supported.
- Store secrets only in an approved vault or PAM.
- Grant access by customer, system, role, purpose and time period.
- Log privileged access and review access periodically.
- Remove access promptly upon role change, contract exit or termination.
- Never place passwords, API keys, recovery codes or private keys in this repository.

### 5.5 Backup and recovery controls
- Define protected workloads, retention, encryption, offsite/immutable copies where appropriate, RPO/RTO and ownership.
- Monitor job results and exceptions.
- Perform restore tests at a risk-based frequency and retain evidence.
- A successful backup job alone is not proof of recoverability.

### 5.6 Supplier controls
- Record service dependencies, supplier owner, support contract, escalation route and renewal date.
- Assess supplier access, data handling, resilience and service commitments.
- Track supplier incidents and SLA contribution.

## 6. Exceptions and emergency work

Exceptions must include business reason, affected customer/system, risk, compensating controls, approver, expiry and remediation owner. Emergency actions must be limited to restoring or protecting service, logged as soon as practicable and reviewed after the event. Repeated emergency use requires corrective action.

## 7. Records and retention

Records include contracts, approvals, tickets, changes, access logs, monitoring evidence, maintenance reports, restore tests, customer reports and exit certificates. Retention periods must be defined by contract, law, security policy and business need. Do not invent a universal retention period.

## 8. Non-compliance

Suspected non-compliance, data exposure, unauthorized access, missed critical control or material SLA risk must be escalated to the Service Manager and relevant Security/Management owner. Corrective actions must have an owner, due date and closure evidence.

## 9. Review

Review at least annually, after material service-model changes, major incidents, significant audit findings or changes in legal/contractual obligations.
