# Framework Quality & Release Tracker

**Framework:** MSTAR IT Outsourcing Service Management Framework  
**Branch:** `docs/it-outsourcing-service-management`  
**Status:** Draft for controlled review — not approved for production  
**Last updated:** 2026-12-13

## 1. Work progress

| Work package | Scope | Status | Evidence |
|---|---|---|---|
| WP-01 Lifecycle baseline | 5 lifecycle phases and 26 process IDs | Complete as document baseline | Master Process Register |
| WP-02 SOP library | 26 standalone SOPs and phase SOP packs | Complete as first draft; targeted expansion and review ongoing | SOP/Processes |
| WP-03 Process diagrams | 26 process-level flowcharts | Count verified | SOP/11-PROCESS-LEVEL-FLOWCHARTS.md |
| WP-04 Forms and records | FRM-001 to FRM-020 | 20 unique form IDs verified | 06-Templates |
| WP-05 Operating model | B2P/B2C towers and L1-L6 role ladder | Draft complete | SERVICE-LINE-OPERATING-MODEL.md |
| WP-06 Cross-functional standards | Contract, workforce, security, finance, tooling/evidence, KPI and assurance | Draft documents added and indexed | Governance, 04, 07, 09 folders |
| WP-07 Release control | Roadmap, 30-item readiness checklist and 15 acceptance scenarios | Draft complete; execution evidence pending | IMPLEMENTATION-CHECKLIST.md and IMPLEMENTATION-ACCEPTANCE-TEST-PLAN.md |
| WP-08 Quality assurance | Link validation, process consistency, role/approval review, sample testing | Structural audit complete; operational validation pending | This tracker and review findings |

## 2. Verified structural counts

- 26 standalone SOP files: PRE 5, ONB 5, OPS 9, GOV 4, EXT 3.
- 26 process-level flowchart sections.
- 30 unique form identifiers (FRM-001 through FRM-030), including 10 extended control forms.
- 30 release-readiness checklist items.
- 15 implementation acceptance scenarios.

Counts confirm document presence only. They do not prove operational effectiveness, customer acceptance or management approval.

## 3. Structural quality audit results

- 26/26 standalone SOPs checked for trigger, inputs/prerequisites, RACI, procedure, controls, evidence, KPI/measure, related forms, SLA/target, escalation and exit gate.
- 26/26 process-level flowchart sections matched to the 26 process IDs.
- 26/26 direct SOP links in the Master Process Register matched an existing file.
- 26/26 process SOPs contain a related forms/records section; the process-to-form map references the FRM-001 to FRM-030 catalog.
- Process-level RACI check: exactly one internal A per process row; customer approval is identified separately as A*.
- High-level RACI approval gates for contract execution, customer access, customer-impacting change, risk acceptance and service closure were corrected and rechecked.

These are repository/document-structure checks. They do not replace a real customer pilot, security testing, Finance validation, legal review or signed management approval.

## 4. Open quality tasks

1. Complete cross-reference validation for every Markdown link in the framework.
2. Validate all approval gates against the Delegation of Authority Matrix and customer Authorization Matrix.
3. Review each of the 26 SOPs against the standard: trigger, scope, RACI, inputs, steps, approvals, controls, exception, SLA/OLA, evidence, KPI and exit gate.
4. Reconcile RACI accountabilities and delegated approval authority; confirm one internal accountable process owner per process.
5. Align all FRM references in SOPs with actual fields and template ownership.
6. Confirm metric formulas, time-zone/calendar rules and exclusions against the customer contract before use.
7. Execute scenario-based pilot tests and attach evidence.
8. Obtain process-owner, Security, Finance, Service Delivery and executive approval.

## 5. Release decision criteria

Production release is blocked until critical acceptance tests pass, high risks are treated or formally accepted, named owners/approvers are assigned, customer-specific baselines are approved, operational systems are configured, staff competency is evidenced and management signs the release decision.

## 6. Change log

| Date | Change |
|---|---|
| 2026-12-13 | Added cross-functional standards, extended rollout and release checklist, linked all 26 standalone SOPs to their forms/evidence, added FRM-021 to FRM-030, mapped every SOP to forms/evidence, expanded six short operational SOPs, added Delegation of Authority and standardized SOP navigation. |


## 7. Latest repository verification

- Branch comparison against `main`: **ahead 202 commits, behind 0**.
- Changed files in comparison: **110**.
- Process Register direct SOP links: **26/26 valid**.
- Process-level RACI: **26/26 rows have exactly one internal A**; external A* approvals remain separate.
- High-level RACI: approval-gate check passed for all activity rows.
- No pull request created and no merge to `main`.

## 8. Current release classification

**Document baseline:** structurally complete for controlled management review.  
**Operational pilot:** not yet executed; test results must be attached after a real customer/service is selected.  
**Production release:** blocked pending named role assignments, customer-specific contract/SLA and authority mapping, tool configuration, competency evidence, Security/Privacy/Finance/Legal review as applicable, pilot acceptance and executive approval.


## 9. English Edition Standardization — 2026-12-13

- Created the single English navigation hub: `START-HERE.md`, with lifecycle reading order and direct links to all 26 standalone SOPs.
- Created `ISO-SOP-CONTROLLED-TEMPLATE.md` and added the navigation link to the English framework README and SOP library README.
- Standardized all 26 English standalone SOPs (PRE 5, ONB 5, OPS 9, GOV 4, EXT 3) with document-control metadata, Draft/not-effective status, record retention, CAPA, competence, review/change control, approval history and release gates.
- Ensured all 26 SOPs contain a process Mermaid flowchart (retaining existing embedded diagrams or adding the corresponding process-level diagram) and embedded the applicable FRM template sections identified in each SOP. The central FRM library remains the master template set.
- Updated the English standalone SOP register and SOP library navigation.

**Verification boundary:** structural standardization and presence of required sections were performed as a document update. A complete semantic audit of every instruction, approval gate, RACI, SLA/OLA, form-field applicability and customer-specific implementation remains open. All English SOPs remain Draft until named ownership, formal review/approval, pilot evidence, training and effective dates are recorded. No merge to `main` and no pull request were created.


## 10. Vietnamese–English structural alignment — 2026-12-13

- Reworked the English `START-HERE.md` to follow the Vietnamese navigation model: recommended reading sequence, five lifecycle stages, sequential numbering 1–26, governance references, role-based usage guidance and explicit Draft/not-effective release status.
- Expanded the English SOP Governance Standard to state the same standalone-SOP requirement, complete embedded FRM requirement, common record metadata, master-form reconciliation, ISO-referenced document-control fields, evidence/acceptance requirements and release prerequisites as the Vietnamese standard.
- Updated the English controlled SOP template to require common metadata and information-protection instructions in every embedded form.
- Added the common record metadata and information-protection block to the embedded-form sections of all 26 English process SOPs (PRE 5, ONB 5, OPS 9, GOV 4, EXT 3).
- Kept the English and Vietnamese process IDs, FRM IDs, lifecycle sequence and Draft/not-effective control status aligned.

**Remaining bilingual QA:** the structural changes above do not constitute a line-by-line translation or semantic equivalence audit. The full text of each English SOP, every Mermaid decision/branch, each FRM field, RACI assignment, SLA/OLA rule, approval authority, cross-reference and governance document must still be compared against its Vietnamese counterpart. Any discrepancy must be corrected in the relevant English file and verified before either edition is approved for operational release. No merge to `main` and no pull request were created.


## 11. Mermaid flowchart display QA — 2026-12-13

**Scope inspected and updated:** all 26 Vietnamese process SOPs and all 26 English process SOPs; the six lifecycle flowcharts in each language; and the governance-standard workflow in each language.

**Corrections applied:** long node and decision labels have been given explicit `<br/>` line breaks at readable word boundaries. The wording and process logic were retained; this is a presentation/layout correction, not a process redesign. Vietnamese and English files were updated in parallel.

**Post-change source inspection:**
- 26/26 Vietnamese process SOPs contain one Mermaid flowchart block each.
- 26/26 English process SOPs contain one Mermaid flowchart block each.
- 6/6 lifecycle flowchart blocks in Vietnamese and 6/6 in English are present.
- 1/1 governance-standard flowchart block in Vietnamese and 1/1 in English are present.
- Total inspected: 66 Mermaid flowchart blocks.
- All inspected blocks begin with a recognized `flowchart` direction declaration.
- No remaining node/decision labels longer than 34 characters were found without an explicit line break in the source-level check.

**Validation limitation:** this was a source-level Mermaid structure and label-wrapping inspection. A rendered visual regression test in GitHub/browser was not available in this pass. Therefore, final visual confirmation at the actual display width remains a release QA item; any renderer-specific clipping or unusual branch collision must be corrected after visual review.


## 12. Mermaid GitHub Preview — second-pass clipping correction — 2026-12-13

The first label-wrapping pass used lines up to approximately 27 characters. The PRE-01 GitHub Preview screenshot showed that this was still too wide for the rendered node width: visible labels were clipped even though the Mermaid source contained the full wording. This is a renderer/layout issue, not missing process content.

**Corrective action:** reflowed labels in every Mermaid node and decision across all 26 Vietnamese SOPs, all 26 English SOPs, both lifecycle-flowchart documents (six diagrams each) and both governance-standard documents. Each rendered text line is now limited to 15 characters at word boundaries, using explicit Mermaid line breaks. Original wording and process branches are retained.

**Scope:** 66 Mermaid blocks across the Vietnamese and English editions. The PRE-01 Vietnamese and English files were re-fetched after the correction; each contains one flowchart, eight nodes/decisions, and no label line longer than 15 characters.

**Visual acceptance remains open:** the GitHub Preview must be refreshed and visually checked after this second-pass correction. Source-level line-width checks reduce the clipping risk but do not replace an actual rendered preview check.
