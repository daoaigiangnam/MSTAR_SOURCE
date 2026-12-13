# QUẢN TRỊ DỊCH VỤ — Bộ SOP Chi tiết

**Mã tài liệu:** MSTAR-ITOS-SOP-GOV-001 | **Phiên bản:** 1.0.0 | **Trạng thái:** Dự thảo  
**Chủ sở hữu:** Service Manager / Service Delivery

## GOV-01 — SLA và KPI
Chuyển hợp đồng thành metric dictionary: type SLA/KPI, definition, owner, formula, numerator/denominator, priority, scope, calendar/timezone, start/stop, pause/exclusion, source, target approval. Sao chép SLA từ signed agreement, không suy diễn. Cấu hình/test ITSM clock với P1-P4, after-hours, pause, reopen, customer dependency. Chốt kỳ; extract raw immutable data; preserve query/version. Validate duplicate/missing timestamp/incorrect priority/invalid pause/reopen/exclusion/source outage. Calculate by customer/service/priority; show sample/data quality. Compare target, identify breach/near miss/trend/root cause; assign corrective action; review with customer; retain approval/report. Disclose denominator/exclusions; no unversioned formula change. Records: KPI dictionary/raw extract/calculation/validation/scorecard.

## GOV-02 — Báo cáo và Rà soát Khách hàng
Monthly report: executive summary, scope/volume, ticket/backlog, SLA/KPI, major/repeat incident/RCA, change/emergency change, maintenance, availability/monitoring/capacity, backup/restore, access/security exception, risk/supplier/customer dependency, satisfaction, finance/service credit when authorized, improvement/decisions/actions. Process: confirm period/timezone/cut-off/recipients/classification/contract due date; freeze source extract/query/timestamp/version; reconcile counts/duplicates/missing/pauses/exclusions; collect tower commentary and separate fact/analysis/assumption/forecast/limitation; calculate numerator/denominator/target/actual/trend; explain breaches/customer impact/root cause/dependency/action; Security/Account review restricted/commercial content; distribute only to authorized recipients; hold review meeting; record minutes/decision/owner/due/acceptance/escalation; follow overdue actions. No unsupported claims/manual metric adjustment. Records: FRM-015/017, extracts, calculation, validation, report, distribution, minutes, action/dispute log.

## GOV-03 — Rủi ro, Tuân thủ và Nhà cung cấp
Risk register fields: cause-event-impact, service/CI, likelihood, impact, inherent/residual rating, controls, treatment, owner, approver, due, expiry, evidence. Identify from assessment/incident/change/audit/capacity/access/backup/supplier/feedback. Treat avoid/mitigate/transfer/accept; acceptance authorized/time-bound/compensating control. Review high risks weekly/monthly. Supplier register: service/contract/owner/support contacts/escalation/SLA contribution/access/data exposure/renewal/continuity dependency. Monitor supplier incidents/performance; track compliance with qualified Legal/Security owner; verify treatment effectiveness. No self-acceptance material risk. Supplier SLA does not remove provider accountability. Records: risk/exception/supplier/obligation registers and minutes.

## GOV-04 — Cải tiến Liên tục
Register opportunity from SLA/incident/feedback/audit/automation/lifecycle/risk/capacity. Define problem/opportunity/baseline/expected outcome/benefit/cost/effort/risk/dependency. Classify included BAU improvement vs chargeable project/change. Obtain sponsor/approval; assign owner/milestones/measures; implement via approved Change/project; measure benefit/unintended effects vs baseline; obtain customer acceptance; update SOP/knowledge/monitoring/training/catalog; close with evidence/lessons. Do not silently convert chargeable work to BAU or alter scope. KPI: verified benefit, improvement aging, repeat incident reduction, action closure. Records: FRM-018, business case, change/project, before-after evidence, acceptance.

## VÒNG QUẢN TRỊ THÁNG
Chốt kỳ/trích xuất → xác thực dữ liệu/SLA/KPI → đầu vào technical/process owner → Service Manager quality review → phân phối báo cáo an toàn → customer service review → assign action owner/due date → follow-up prior actions/risk escalation.

## CỔNG KẾT THÚC QUẢN TRỊ
Kỳ chỉ đóng khi source data preserved, calculation reproducible, exclusions disclosed, report approved, customer review recorded và actions có owner/due date.
