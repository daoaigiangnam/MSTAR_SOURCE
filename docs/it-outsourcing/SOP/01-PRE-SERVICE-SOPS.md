# PRE-SERVICE — Detailed Standard Operating Procedures

**Document ID:** MSTAR-ITOS-SOP-PRE-001 | **Version:** 1.0.0 | **Status:** Draft  
**Process owner:** Account Manager (PRE-01/04/05); Service Manager (PRE-02); Technical Lead (PRE-03).

> Apply the [SOP Governance Standard](00-SOP-GOVERNANCE-STANDARD.md). All commercial commitments and contractual SLA require delegated approval. Do not treat sample/internal targets as contract terms.

## PRE-01 — Customer Qualification

### Purpose, scope and trigger
Determine whether an opportunity is strategically, technically, operationally, legally and commercially suitable before committing proposal resources. Trigger: new lead, RFP/RFQ, renewal, scope expansion or material change in customer demand.

### RACI
| Activity | Account Manager | Service Manager | Technical Lead | Security/Legal/Finance | Customer |
|---|---|---|---|---|---|
| Register and qualify lead | A/R | C | I | I | C |
| Validate service capability | C | A | R | C | C |
| Review risk/compliance | R | A | C | R | C |
| Proceed/decline decision | R | C | C | C | I |

### Inputs and prerequisites
Opportunity/RFP; customer profile; business outcomes; known scope/sites/users/volumes; requested coverage; technology landscape; procurement timeline; preliminary budget; known legal/security constraints.

### Workflow
```mermaid
flowchart TD
 A[Lead / RFP / Renewal] --> B[Register opportunity and owner]
 B --> C[Discovery and stakeholder map]
 C --> D[Capability, capacity and risk review]
 D --> E{Feasible and commercially viable?}
 E -- No --> F[Decline or document conditions]
 E -- Yes --> G[Approve pursuit and discovery]
 F --> H[Record decision and notify]
 G --> H
```

### Work instructions
1. Create unique opportunity ID; record source, date, customer, deadline and accountable Account Manager.
2. Identify decision maker, service owner, technical owner, procurement, finance, legal and security contacts; mark unverified contacts.
3. Capture outcomes, service towers, sites, users/endpoints, hours, languages, onsite needs, critical periods, ticket volumes and expected growth.
4. Ask for known technology, incumbent providers, suppliers, integrations, data sensitivity, regulatory obligations and transition deadline.
5. Service Manager validates operating model, staffing, skills, shift/backup coverage, geographic reach, tools and continuity.
6. Technical Lead reviews technology fit, unsupported platforms, supplier dependencies and material unknowns.
7. Security/Legal/Finance review material data, access, liability, privacy, contract and commercial concerns.
8. Score strategic fit, capability, capacity, delivery risk, dependency and commercial viability using the organization's approved scoring model.
9. Decide Proceed / Proceed with Conditions / Decline. Conditions require named owner, due date and approval.
10. Record rationale and notify stakeholders; no proposal or SLA promise beyond approved authority.

### Controls and evidence
Required: opportunity record, discovery notes, stakeholder map, capacity/capability assessment, risk log, decision and approver. Do not collect production credentials during qualification. Do not promise coverage or response targets before capacity and contract review.

### SLA/OLA, escalation and closure
Internal pursuit turnaround is set by sales governance, not this SOP. Escalate deadline pressure, capability gaps, material legal/security concern or unapproved commitment to Service Director. Close when decision and rationale are recorded.

### KPIs and records
Qualification cycle time; proceed/decline rate; opportunities accepted with unresolved conditions; commitments later found infeasible. Records: FRM-001, opportunity register, risk register.

---

## PRE-02 — Requirements & Service Scope Assessment

### Purpose, scope and trigger
Create an unambiguous, measurable service baseline. Trigger: qualified opportunity, renewal, service expansion or scope dispute.

### RACI
| Activity | Account Manager | Service Manager | Technical Lead | Security/Legal | Customer Service Owner |
|---|---|---|---|---|---|
| Facilitate discovery | R | A | R | C | C |
| Define operational scope | C | A/R | C | C | C |
| Validate technical boundaries | I | A | R | C | C |
| Approve baseline | R | R | C | C | A* |

*A is the authorized customer signatory under contract/delegation; internal owner must also approve feasibility.

### Inputs
Qualification record; customer objectives; asset/service information; volume estimates; locations; support hours; contract/RFP requirements; security/privacy obligations; supplier responsibilities.

### Workflow
```mermaid
flowchart TD
 A[Approved opportunity] --> B[Discovery workshops]
 B --> C[Decompose service and requirements]
 C --> D[Classify in / out / conditional / project]
 D --> E[Define volumes, hours, SLA and responsibilities]
 E --> F[Feasibility and gap review]
 F --> G{Customer and internal approval?}
 G -- No --> H[Resolve assumptions and redlines]
 H --> E
 G -- Yes --> I[Baseline and version scope]
```

### Work instructions
1. Schedule discovery with business, technical, security, procurement and service stakeholders.
2. Capture business outcome, service tower, supported users/sites/devices/systems, criticality, operating hours, languages and support channels.
3. Quantify demand: users, endpoints, locations, monthly ticket volume, peak periods, onsite dispatch, after-hours and project/change demand.
4. For each requirement assign unique ID, description, priority, acceptance criteria, service owner and evidence source.
5. Classify each item: In Scope, Out of Scope, Conditional, Project/Change, Customer Responsibility or Third Party.
6. Define service boundaries and units: per user/device/site/application, ticket limits, dispatch radius, included hours and overage rules.
7. Define service hours/calendar/time zone; priority model; response/update/restoration/resolution measures; pause/exclusion rules and reporting.
8. Build responsibility matrix covering customer, provider and supplier duties, including approvals, licenses, backups, security and vendor support.
9. Record assumptions, dependencies, constraints, transition prerequisites, exclusions and unresolved questions.
10. Technical Lead and Service Manager validate feasibility, staffing and tooling. Account Manager validates commercial consistency.
11. Walk through each requirement with customer; resolve ambiguity; version the baseline and obtain internal plus authorized customer approval.

### Controls and evidence
No vague “all IT support” scope. Every included service has boundary, unit, hours, volume/limit, responsibility and acceptance criteria. Keep contractual SLA separate from internal OLA. Evidence: FRM-002/004, signed scope matrix, meeting minutes, assumption/exclusion log.

### SLA/OLA and escalation
Assessment due date is project-specific. Escalate unbounded scope, missing volumes, unsupported systems, unclear customer duties or unachievable targets before proposal. Closure: approved, versioned scope baseline.

### KPIs and records
Requirements traceability (% requirements with owner and acceptance); unresolved assumptions at approval; post-contract scope disputes. Records: requirements register, scope matrix, responsibility matrix, SLA definition sheet.

---

## PRE-03 — IT Infrastructure Assessment

### Purpose, scope and trigger
Establish a factual current-state baseline, operational risks and transition effort. Trigger: before proposal where access is authorized, or before onboarding baseline.

### RACI
| Activity | Service Manager | Technical Lead | Engineer | Security Owner | Customer System Owner |
|---|---|---|---|---|---|
| Approve assessment scope | A | R | I | C | A* |
| Perform discovery | I | A | R | C | C |
| Assess security/control gaps | C | R | C | A | C |
| Validate findings | A | R | C | C | A* |

### Inputs and prerequisites
Written authorization; scope/ROE; customer contacts; architecture/inventory; maintenance windows; safe discovery method; data-handling instructions; NDA/contract where applicable.

### Workflow
```mermaid
flowchart TD
 A[Authorization and scope] --> B[Collect existing documentation]
 B --> C[Approved discovery and interviews]
 C --> D[Validate assets and dependencies]
 D --> E[Assess lifecycle, capacity, resilience and security]
 E --> F[Rate findings and remediation]
 F --> G[Customer fact-check]
 G --> H[Issue baseline and risk register]
```

### Work instructions
1. Confirm written authorization, permitted systems, source IPs/tools, methods, time windows, prohibited tests, data handling and emergency stop contact.
2. Collect existing network diagrams, asset lists, contracts, warranties, cloud subscriptions, backup reports, monitoring and known issue logs.
3. Inventory WAN/ISP, routers/firewalls, switches, Wi-Fi, VLAN/IP, DNS/DHCP, servers, virtualization, storage, endpoints, MDM, cloud/SaaS, identity, applications, databases and security tools.
4. Record CI ID, hostname, IP/FQDN, site, owner, model/version, lifecycle, warranty/support, criticality, business service and source/date/confidence.
5. Map dependencies: user → endpoint → network → identity → application → database/compute/storage → provider/supplier.
6. Review capacity, EOL/EOS, patch posture, configuration backup, redundancy, single points of failure, privileged access, logging, endpoint protection and monitoring.
7. Review backup scope, retention, offsite/immutable design where applicable, restore test evidence, RPO/RTO and DR dependencies.
8. Classify findings by impact, likelihood, exposure, evidence confidence and remediation urgency; separate fact from assumption.
9. Estimate transition effort, unsupported components, supplier dependencies and mandatory remediation before service acceptance.
10. Review factual accuracy and limitations with customer system owner; record disagreements without silently changing evidence.
11. Issue baseline report, diagrams, inventory, risk/gap register and recommended actions.

### Controls and evidence
No scanning, penetration testing, exploit validation, password testing, configuration changes or disruptive discovery without explicit authorization. Use read-only methods where possible. Do not export secrets or unnecessary personal data. Evidence: FRM-003/006, authorization, discovery log, sanitized outputs, diagrams, risk register and customer review record.

### SLA/OLA, escalation and closure
Assessment schedule is agreed per engagement. Stop and escalate if scope/authorization is unclear, service stability is threatened or sensitive data is encountered. Closure requires findings review and limitations acknowledgement.

### KPIs and records
Asset verification coverage; critical dependency coverage; high-risk findings with owners; assessment rework due to inaccurate baseline. Records: inventory, topology, assessment report, risk register.

---

## PRE-04 — Service Proposal, Solution & Costing

### Purpose and trigger
Produce a deliverable, supportable service and transparent commercial model after scope and assessment are sufficiently mature.

### RACI
| Activity | Account Manager | Service Manager | Technical Lead | Finance | Security/Legal |
|---|---|---|---|---|---|
| Solution design | C | A | R | I | C |
| Capacity and staffing | C | A/R | C | C | I |
| Cost and margin | R | C | C | A | I |
| Proposal approval | R | C | C | C | C |
| Customer submission | A/R | C | I | I | I |

### Inputs
Approved scope; assessment; volumes; coverage; supplier quotes; staffing rates; platform/license requirements; transition estimate; risk and assumptions.

### Workflow and work instructions
1. Confirm source baselines and unresolved conditions; stop if material scope/volume assumptions are missing.
2. Design service model: service desk, L1-L3, onsite/field support, infrastructure/cloud/application towers, supplier interface and escalation.
3. Define coverage, shift patterns, language, location, dispatch, holiday/after-hours and continuity.
4. Model demand by ticket type, complexity, handle time, concurrency, peaks, project/change and non-ticket workload.
5. Calculate staffing, skills, supervision, primary/backup coverage, leave, training, attrition and capacity buffer.
6. Define tooling, monitoring, ITSM, remote support, security, vault/PAM, endpoint agents, licenses and reporting.
7. Estimate one-time transition, discovery, migration, documentation, training and parallel-run cost separately from recurring operations.
8. Include supplier charges, travel, taxes, hardware/software, inflation/indexation, overage, change/project rates and exit assistance.
9. Define assumptions, exclusions, dependencies, customer responsibilities, service credits/remedies only as approved, and commercial change process.
10. Validate technical feasibility, security, staffing, gross margin and risk; document scenario sensitivity for uncertain demand.
11. Obtain delegated approval from Service Director/Finance/Legal as required; issue controlled proposal version.
12. Track clarifications and deviations; update cost/scope baseline after approved changes.

### Controls and evidence
No SLA commitment without capacity and calendar validation. No price commitment outside delegation. Do not conceal transition costs or supplier dependencies. Evidence: solution design, capacity model, costing workbook, risk review, approval record and proposal version.

### KPIs and records
Forecast vs actual effort; gross margin variance; transition estimate variance; scope assumptions changed after award. Records: solution pack, resource plan, costing and approval.

---

## PRE-05 — Contract, SLA & Service Catalog

### Purpose and trigger
Convert approved solution into enforceable obligations and operationally configured service. Trigger: preferred bidder, contract negotiation, renewal or material variation.

### RACI
| Activity | Account Manager | Service Manager | Legal/Finance | Security | Customer Authorized Signatory |
|---|---|---|---|---|---|
| Coordinate contract | A/R | C | R | C | C |
| Validate operational SLA | C | A/R | C | C | C |
| Review privacy/security terms | C | C | C | A/R | C |
| Execute agreement | R | I | C | I | A* |
| Configure service catalog | C | A | I | C | C |

### Inputs
Approved proposal, scope, solution, price, risk register, customer procurement terms, security/privacy requirements, supplier terms and authority matrix.

### Workflow and work instructions
1. Assemble scope, service description, assumptions, exclusions, volumes, service hours, price and transition/exit obligations.
2. Review legal entity, term, renewal, termination notice, liability, indemnity, insurance, confidentiality, IP, data ownership, privacy, subcontracting and dispute terms with qualified reviewers.
3. Define SLA metrics individually: response, update, restoration, resolution, availability, service request fulfilment and reporting.
4. For each SLA define priority, clock start/stop, calendar/time zone, pause conditions, exclusions, measurement source, sample population and remedy/credit if applicable.
5. Validate target achievability against staffing, suppliers, tooling, customer duties and dependency assumptions.
6. Define security schedules: access, MFA, privileged access, logging, incident notification, data location/transfer, retention/deletion and audit rights.
7. Define customer approval matrix, change authority, maintenance windows, emergency contact and communication cadence.
8. Define service catalog entries, standard request authorization, included volumes, limits, exclusions, chargeable work and change/project route.
9. Resolve redlines and record approved deviations. Do not allow proposal and contract contradictions.
10. Obtain authorized signatures; register contract version, effective/expiry/notice dates, obligations and owner.
11. Configure service record, SLA clocks, queues, catalog, reporting and renewal reminders; test against examples.
12. Brief delivery team and customer; store signed contract in restricted repository.

### Controls and evidence
Signed agreement and schedules are authoritative. No verbal change to scope/SLA. Legal/privacy clauses require qualified review. Evidence: executed contract, SLA schedule, service catalog, authority matrix, approval and configuration test.

### SLA/OLA and escalation
Contractual SLA is exactly the signed target and clock rule. Configuration mismatch must be escalated before activation. Closure: contract effective, obligations registered, service catalog/SLA configuration tested and operational owner accepts handover.

### KPIs and records
Contract completeness; SLA configuration defects; renewals/notice dates missed; scope disputes. Records: contract register, obligation calendar, SLA definition sheet, catalog and FRM-004.

## PRE-SERVICE EXIT GATE
Do not hand over to Operations until there is: approved scope; signed/effective contract or explicit transition authorization; validated SLA and calendar; service solution and capacity; customer authority/contact matrix; security/privacy obligations; transition assumptions and risks; and named Account/Service owners. Any exception requires documented authority, risk, expiry and compensating control.