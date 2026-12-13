# Lifecycle Flowcharts and Control Gates

**Document ID:** MSTAR-ITOS-SOP-GOV-009 | **Version:** 1.0.0 | **Status:** Draft

## End-to-end customer lifecycle
```mermaid
flowchart TD
 A[Lead / Opportunity] --> B[PRE-SERVICE]
 B --> C{Contract and scope approved?}
 C -- No --> B
 C -- Yes --> D[Transition and Onboarding]
 D --> E{Readiness and customer<br/>acceptance?}
 E -- No --> F[Remediate / approved exception]
 F --> D
 E -- Yes --> G[Steady-State Operations]
 G --> H[Service Governance]
 H --> G
 H --> I{Renew, expand or exit?}
 I -- Renew / Expand --> B
 I -- Exit --> J[Exit Planning and Handover]
 J --> K[Access Revocation and<br/>Reconciliation]
 K --> L[Closure and Archive]
```

## PRE-SERVICE gate
```mermaid
flowchart LR
 A[Qualify] --> B[Requirements and scope]
 B --> C[Infrastructure assessment]
 C --> D[Solution and costing]
 D --> E[Contract and SLA]
 E --> F{Approved and effective?}
 F -- No --> B
 F -- Yes --> G[Operations handover]
```

## Onboarding gate
```mermaid
flowchart TD
 A[Sales handover] --> B[Discover and baseline]
 B --> C[Access and documentation]
 C --> D[Configure ITSM, SLA and<br/>monitoring]
 D --> E[Test staffing, runbooks and<br/>escalation]
 E --> F{Critical gaps?}
 F -- Yes --> G[Remediate or authorized<br/>exception]
 G --> E
 F -- No --> H[Internal approval]
 H --> I[Customer acceptance]
 I --> J[Go-live and hypercare]
```

## Operations control loop
```mermaid
flowchart TD
 A[Ticket / Alert / Request] --> B[Verify identity, authority<br/>and scope]
 B --> C{Authorized and in scope?}
 C -- No --> D[Reject / clarify /<br/>commercial change]
 C -- Yes --> E[Classify and prioritize]
 E --> F[Assign owner and SLA clock]
 F --> G[Diagnose / fulfill / change]
 G --> H{Approval or escalation needed?}
 H -- Yes --> I[Obtain approval / escalate]
 I --> G
 H -- No --> J[Validate outcome]
 J --> K[Communicate and update<br/>evidence]
 K --> L[Close / link problem / improve]
```

## Governance loop
```mermaid
flowchart TD
 A[Period close] --> B[Extract source records]
 B --> C[Validate data and SLA rules]
 C --> D[Build KPI and service report]
 D --> E[Quality approval]
 E --> F[Customer service review]
 F --> G[Actions, owners and due dates]
 G --> H[Track and verify effectiveness]
 H --> A
```

## Exit control
```mermaid
flowchart TD
 A[Termination notice] --> B[Validate contract and<br/>appoint Exit Manager]
 B --> C[Inventory service, assets,<br/>data and open work]
 C --> D[Approve exit and transfer plan]
 D --> E[Transfer knowledge and assets]
 E --> F{Receiver accepts?}
 F -- No --> G[Resolve defects / exception]
 G --> E
 F -- Yes --> H[Cutover and revoke access]
 H --> I[Remove agents, tools and<br/>integrations]
 I --> J[Reconcile data, finance and<br/>suppliers]
 J --> K[Customer closure sign-off]
 K --> L[Archive evidence]
```

## Decision gates — no bypass without authorized exception
| Gate | Minimum evidence | Block condition |
|---|---|---|
| Opportunity | Qualification and capacity decision | Capability or risk not accepted |
| Scope | Approved scope, exclusions and responsibilities | Material ambiguity |
| Contract | Executed agreement and SLA | No authority or unachievable SLA |
| Handover | Complete commitment and risk transfer | Critical commitments unknown |
| Go-live | Tested access, ticketing, monitoring, coverage and recovery | Critical security/continuity gap |
| Production change | Risk, approval, test and rollback | Missing authorization or rollback |
| Ticket closure | Resolution, validation and communication | No evidence/outcome |
| Monthly review | Validated data and approved report | Unreconciled metrics |
| Exit | Receiver acceptance, data disposition and access revocation | Residual privileged access or unowned critical work |

Flowcharts describe the control logic; detailed work instructions and customer-specific authority remain in each SOP and service pack.