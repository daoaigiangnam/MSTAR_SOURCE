# MSTAR IT Outsourcing — Service-Line Operating Model

**Document ID:** MSTAR-ITOS-OPS-MODEL-001 | **Version:** 1.0.0 | **Status:** Draft for service design  
**Purpose:** apply one governance framework across distinct service lines without forcing identical staffing, workflow or SLA assumptions.

## 1. Service-line architecture

| Service line | Service towers | Typical scope |
|---|---|---|
| B2P | Service Desk | User intake, identity verification, triage, standard support and communication |
| B2P | Desktop / EUC / Workplace | Desktop, laptop, OS, productivity suite, peripheral and workplace support |
| B2P | Endpoint | Device enrollment, compliance, patching, endpoint security and lifecycle |
| B2P | Field Support | Onsite dispatch, hardware swap, site support, physical checks and local hands |
| B2C | Customer Support | Customer-facing support intake, case handling and service communication |
| B2C | Application Support | L1/L2 application triage, logs, configuration and vendor escalation |
| B2C | Digital Platform | Digital channel/platform availability, incident coordination and release support |
| B2C | Contact Center | Agent workstation, telephony/contact-center platform and operational support |
| B2C | Cloud / Application | Cloud infrastructure, platform, application operations and engineering escalation |

Each contract must select applicable towers and define service boundaries, support hours, languages, volumes, service units, dependencies, customer duties and third-party interfaces.

## 2. Common support levels

| Level | Typical responsibility | Work boundary |
|---|---|---|
| L1 | Service Desk / Support | Intake, verify, classify, prioritize, known-error/standard resolution, communication and record quality |
| L2 | Technical Support | Advanced diagnosis, approved configuration, technical fulfillment and specialist escalation |
| L3 | Senior / Specialist | Complex engineering, root cause, architecture-level remediation and technical standards |
| L4 | Team Lead | Queue/shift control, quality review, workload balancing, coaching and operational escalation |
| L5 | Service Manager | End-to-end customer service, SLA, capacity, risk, reporting and customer governance |
| L6 | Service Delivery Manager | Multi-customer portfolio, service performance, commercial coordination and strategic governance |

Support level is not equivalent to privileged authorization. Each action still requires role-based access and customer approval.

## 3. Routing and ownership rules
- One ticket has one accountable resolver group and one named owner at a time.
- L1 retains customer communication ownership until an explicit handoff is acknowledged.
- L2/L3 own technical diagnosis and work notes for assigned tasks; they must return a clear resolution/next action to L1.
- Field Support receives dispatch only with approved site, contact, access, asset, task and completion criteria.
- Application/Cloud/Platform incidents are linked to the affected business service and dependent CIs.
- Contact Center incidents must identify whether impact is agent workstation, telephony carrier, routing, recording, CRM integration or platform service.
- Supplier escalation does not close provider accountability; provider Service Manager tracks restoration and customer updates.
- Security/privacy incidents follow the security incident route, not ordinary troubleshooting alone.

## 4. Suggested tower responsibility matrix
| Activity | Service Desk | EUC/Endpoint | Field | App/Cloud | Contact Center | Service Manager |
|---|---|---|---|---|---|---|
| Intake and ticket quality | A/R | C | I | C | C | I |
| User endpoint diagnosis | R | A/R | C | I | I | I |
| Onsite hardware task | C | C | A/R | I | I | I |
| Application diagnosis | R | I | I | A/R | C | I |
| Cloud/platform event | R | I | I | A/R | C | I |
| Telephony/contact-center fault | R | C | C | C | A/R | I |
| Major incident command | R | C | C | R | R | A |
| SLA and customer governance | C | C | C | C | C | A/R |

Adjust the matrix per customer and contract. The table is a default routing guide, not an authority to access or change customer systems.

## 5. Shift and capacity control
For each tower record coverage hours, minimum skill mix, primary and backup resource, on-call rota, leave coverage, peak demand, ticket forecast, onsite travel allowance, supplier response dependency and escalation manager. Do not sell 24x7 coverage unless staffing, tooling, escalation and commercial approval support it.

## 6. Service-specific operational metrics
- Service Desk: contact volume, first response, first contact resolution, backlog age, transfer/reassignment and reopen.
- EUC/Endpoint: device compliance, patch status, endpoint incident rate, provisioning lead time and asset accuracy.
- Field Support: dispatch response, first-time fix, revisit rate, travel time and work-order evidence.
- Application/Cloud: service availability, incident restoration, change success, capacity, error rate and recurring problem trend.
- Contact Center: telephony/platform availability, queue/routing incidents, agent-impact minutes, integration failure and major incident communication.
- Common: contractual SLA, customer satisfaction, security/access exceptions, change compliance, documentation and improvement effectiveness.

Metric definitions and targets must be contract/customer-specific. Never compare service towers with materially different case mix without normalization.

## 7. Customer service pack additions
Add service line/tower, L1-L3 boundary, supported technology, support hours, named resolver groups, escalation chain, supplier dependency, onsite dispatch rule, access boundary, monitoring scope, service-specific KPI and out-of-scope examples.

## 8. Design approval gate
Before activation, Service Manager confirms tower selection, workload/capacity, support-level boundaries, primary/backup skills, routing tests, service-specific runbooks, monitoring, supplier interface and customer acceptance.