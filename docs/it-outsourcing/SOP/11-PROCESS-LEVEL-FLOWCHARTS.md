# Process-Level Flowchart Catalog — All 26 Processes

**Document ID:** MSTAR-ITOS-FLOW-001 | **Version:** 1.0.0 | **Status:** Draft  
Each diagram represents the minimum decision path. Follow the linked standalone SOP for detailed steps, authority, controls and evidence.

## PRE-01 — Customer Qualification
```mermaid
flowchart TD
 A[New lead / RFP / renewal] --> B[Register opportunity and owner]
 B --> C[Discovery and stakeholder map]
 C --> D[Capability, capacity, risk and commercial review]
 D --> E{Proceed?}
 E -- No --> F[Decline with rationale]
 E -- Conditional --> G[Assign conditions and due dates]
 E -- Yes --> H[Approve pursuit]
 F --> I[Record and notify]
 G --> I
 H --> I
```

## PRE-02 — Requirements & Service Scope
```mermaid
flowchart TD
 A[Approved opportunity] --> B[Discovery workshops]
 B --> C[Define requirements and service units]
 C --> D[Classify in-scope / excluded / conditional]
 D --> E[Define hours, volumes, SLA and responsibilities]
 E --> F[Feasibility and gap review]
 F --> G{Customer and internal approval?}
 G -- No --> C
 G -- Yes --> H[Version and baseline scope]
```

## PRE-03 — Infrastructure Assessment
```mermaid
flowchart TD
 A[Written authorization] --> B[Collect diagrams and inventory]
 B --> C[Approved discovery and interviews]
 C --> D[Validate CIs and dependencies]
 D --> E[Assess lifecycle, security, capacity and resilience]
 E --> F[Rate findings and remediation]
 F --> G[Customer fact-check]
 G --> H[Publish baseline and risks]
```

## PRE-04 — Solution & Costing
```mermaid
flowchart TD
 A[Approved scope and assessment] --> B[Design service and support model]
 B --> C[Forecast demand and staffing]
 C --> D[Cost transition, tools and operations]
 D --> E[Validate margin, capacity and risk]
 E --> F{Delegated approval?}
 F -- No --> B
 F -- Yes --> G[Issue controlled proposal]
```

## PRE-05 — Contract, SLA & Catalog
```mermaid
flowchart TD
 A[Approved proposal] --> B[Legal, security and finance review]
 B --> C[Define SLA clocks, calendar and exclusions]
 C --> D[Resolve redlines and deviations]
 D --> E{Authorized signatures?}
 E -- No --> D
 E -- Yes --> F[Register contract and obligations]
 F --> G[Configure and test catalog / SLA]
 G --> H[Handover to Operations]
```

## ONB-01 — Sales-to-Operations Handover
```mermaid
flowchart TD
 A[Contract award / transition authorization] --> B[Assemble commitments and evidence]
 B --> C[Handover meeting]
 C --> D[Review gaps, risks and capacity]
 D --> E{Operations accepts?}
 E -- No --> F[Resolve gaps and resubmit]
 F --> C
 E -- Yes --> G[Create customer service record]
```

## ONB-02 — Infrastructure Discovery
```mermaid
flowchart TD
 A[Authorize scope and methods] --> B[Collect customer inventory]
 B --> C[Discover and record CIs]
 C --> D[Map service dependencies]
 D --> E[Reconcile and validate with owners]
 E --> F[Publish CMDB baseline and gaps]
```

## ONB-03 — Access Onboarding
```mermaid
flowchart TD
 A[Access request] --> B[Verify identity, sponsor and purpose]
 B --> C{Approvals complete?}
 C -- No --> D[Reject / clarify]
 C -- Yes --> E[Provision named least-privilege access]
 E --> F[Test MFA, logging and vault]
 F --> G[Register expiry and review]
 G --> H[Periodic review / revoke]
```

## ONB-04 — Documentation & Knowledge
```mermaid
flowchart TD
 A[Collect source documents] --> B[Classify and index]
 B --> C[Create CMDB links and runbooks]
 C --> D[Peer review and safe validation]
 D --> E{Complete and accurate?}
 E -- No --> F[Assign gaps and update]
 F --> C
 E -- Yes --> G[Customer baseline acceptance]
```

## ONB-05 — Go-live
```mermaid
flowchart TD
 A[Transition plan] --> B[Collect readiness evidence]
 B --> C[Test access, ticketing, SLA, monitoring and coverage]
 C --> D{Critical blocker?}
 D -- Yes --> E[Remediate or defer]
 E --> B
 D -- No --> F[Internal approval]
 F --> G[Customer acceptance]
 G --> H[Activate and hypercare]
 H --> I[Hypercare exit review]
```

## OPS-01 — Service Desk & Ticket
```mermaid
flowchart TD
 A[Contact / alert] --> B[Log and verify requester]
 B --> C[Classify, prioritize and link CI]
 C --> D[Assign owner and acknowledge]
 D --> E[Resolve or escalate]
 E --> F[Validate and communicate]
 F --> G[Close with evidence]
```

## OPS-02 — Incident Management
```mermaid
flowchart TD
 A[Incident detected] --> B[Assess impact and priority]
 B --> C{Major / security incident?}
 C -- Yes --> D[Incident command and escalation]
 C -- No --> E[Assign resolver]
 D --> F[Contain and restore]
 E --> F
 F --> G[Validate service and notify]
 G --> H[Review / problem / corrective actions]
```

## OPS-03 — Service Request
```mermaid
flowchart TD
 A[Catalog request] --> B[Verify identity and eligibility]
 B --> C[Obtain required approvals]
 C --> D{In scope and authorized?}
 D -- No --> E[Reject / route to change or quote]
 D -- Yes --> F[Assign and fulfill standard task]
 F --> G[Validate and update records]
 G --> H[Notify and close]
```

## OPS-04 — Problem Management
```mermaid
flowchart TD
 A[Recurring / major / unknown issue] --> B[Register and link incidents]
 B --> C[Investigate evidence and hypotheses]
 C --> D[Workaround / known error]
 D --> E[Approve corrective change]
 E --> F[Implement and verify effectiveness]
 F --> G[Publish RCA and close]
```

## OPS-05 — Change & Release
```mermaid
flowchart TD
 A[Change request] --> B[Classify and assess risk]
 B --> C[Plan test, backup and rollback]
 C --> D[Obtain technical and customer approvals]
 D --> E{Approved and window valid?}
 E -- No --> F[Rework / reschedule]
 F --> C
 E -- Yes --> G[Implement and test]
 G --> H{Successful?}
 H -- No --> I[Rollback / incident]
 H -- Yes --> J[Update CMDB and close]
 I --> K[Post-implementation review]
 J --> K
```

## OPS-06 — Monitoring & Event
```mermaid
flowchart TD
 A[Define scope and metrics] --> B[Configure secure collection and thresholds]
 B --> C[Test alert and routing]
 C --> D[Detect and correlate event]
 D --> E{Actionable impact?}
 E -- No --> F[Tune / suppress with expiry]
 E -- Yes --> G[Create incident and assign]
 G --> H[Track acknowledgement and resolution]
```

## OPS-07 — Preventive Maintenance
```mermaid
flowchart TD
 A[Maintenance plan due] --> B[Assess risk, window and dependencies]
 B --> C[Obtain customer / change approval]
 C --> D[Pre-check and backup]
 D --> E[Perform approved work]
 E --> F[Post-check and validate]
 F --> G[Record evidence and follow-up]
```

## OPS-08 — Backup, Restore & DR
```mermaid
flowchart TD
 A[Define workload, RPO/RTO and retention] --> B[Configure and monitor backup]
 B --> C{Job successful?}
 C -- No --> D[Investigate and remediate]
 D --> B
 C -- Yes --> E[Schedule representative restore test]
 E --> F[Validate integrity and application]
 F --> G[Record achieved RPO/RTO and gaps]
 G --> H[DR exercise and improvement]
```

## OPS-09 — Access, Security & Endpoint
```mermaid
flowchart TD
 A[Joiner / mover / leaver / access event] --> B[Verify identity, sponsor and scope]
 B --> C[Approve least-privilege action]
 C --> D[Provision / modify / secure endpoint]
 D --> E[Log and recertify]
 E --> F{Role ended or compromise?}
 F -- Yes --> G[Revoke / isolate / rotate]
 F -- No --> H[Continue periodic review]
 G --> I[Verify and close]
```

## GOV-01 — SLA & KPI
```mermaid
flowchart TD
 A[Period close] --> B[Extract authoritative data]
 B --> C[Validate source, clock and exclusions]
 C --> D[Calculate metrics and sample sizes]
 D --> E[Review breach and data quality]
 E --> F[Approve scorecard and actions]
```

## GOV-02 — Service Reporting & Review
```mermaid
flowchart TD
 A[Validated scorecard] --> B[Collect tower narratives]
 B --> C[Draft and quality review report]
 C --> D[Distribute securely]
 D --> E[Customer service review]
 E --> F[Record decisions and actions]
 F --> G[Track action closure]
```

## GOV-03 — Risk, Compliance & Supplier
```mermaid
flowchart TD
 A[Risk / supplier issue identified] --> B[Register and rate exposure]
 B --> C[Define treatment and owner]
 C --> D{Accept residual risk?}
 D -- Yes --> E[Authorized time-bound acceptance]
 D -- No --> F[Mitigate / avoid / transfer]
 E --> G[Monitor expiry and controls]
 F --> G
 G --> H[Verify and close]
```

## GOV-04 — Continual Improvement
```mermaid
flowchart TD
 A[Improvement opportunity] --> B[Baseline and quantify benefit]
 B --> C[Assess cost, risk and scope]
 C --> D[Obtain sponsor and approval]
 D --> E[Implement via change / project]
 E --> F[Measure benefit and side effects]
 F --> G[Update SOP and close]
```

## EXT-01 — Exit Planning
```mermaid
flowchart TD
 A[Termination notice] --> B[Validate contract and appoint Exit Manager]
 B --> C[Inventory transfer scope and obligations]
 C --> D[Plan cutover, continuity and data handling]
 D --> E[Obtain customer and internal approval]
 E --> F[Execute exit plan]
```

## EXT-02 — Handover
```mermaid
flowchart TD
 A[Approved transfer scope] --> B[Prepare sanitized service and asset pack]
 B --> C[Secure transfer and manifest]
 C --> D[Walkthrough and receiver validation]
 D --> E{Accepted?}
 E -- No --> F[Resolve defect / exception]
 F --> C
 E -- Yes --> G[Sign handover and transfer ownership]
```

## EXT-03 — Access Revocation & Closure
```mermaid
flowchart TD
 A[Approved cutover] --> B[Revoke accounts, sessions, tokens and keys]
 B --> C[Remove agents, tunnels and integrations]
 C --> D[Reconcile assets, data, suppliers and finance]
 D --> E[Transfer open work and residual risks]
 E --> F[Verify evidence and obtain sign-off]
 F --> G[Archive and close]
```
