-- PayrollCare Phase 3 preflight checks.
-- Ön kontrol sorguları; bu dosya veri değiştirmez.
-- Run these SELECT statements against a BACKUP or staging copy before applying migrations.

-- 1. Duplicate employee codes/emails that would block unique indexes.
-- Benzersiz indeksleri engelleyecek yinelenen çalışan kodlarını/e-postalarını bul.
SELECT emp_code, COUNT(*) AS row_count FROM employeesinfo GROUP BY emp_code HAVING COUNT(*) > 1;
SELECT email, COUNT(*) AS row_count FROM employeesinfo GROUP BY email HAVING COUNT(*) > 1;
SELECT email, COUNT(*) AS row_count FROM hrminfo GROUP BY email HAVING COUNT(*) > 1;

-- 2. Duplicate salary configuration and deduction names.
-- Yinelenen maaş kademelerini ve kesinti adlarını bul.
SELECT grade, COUNT(*) AS row_count FROM basicsalaryinfo GROUP BY grade HAVING COUNT(*) > 1;
SELECT deductionTypes, COUNT(*) AS row_count FROM deductioninfo GROUP BY deductionTypes HAVING COUNT(*) > 1;

-- 3. Duplicate payslips per employee/month; the application expects one per month.
-- Uygulama çalışan/ay başına tek bordro bekler; tekrarları bul.
SELECT empCode, salaryMonth, COUNT(*) AS row_count FROM salaryinfo GROUP BY empCode, salaryMonth HAVING COUNT(*) > 1;

-- 4. Orphan sanctions whose employee no longer exists.
-- Artık bulunmayan çalışanlara bağlı yaptırım kayıtlarını bul.
SELECT s.sanID, s.empID, s.emp_code
FROM sanctionsinfo s
LEFT JOIN employeesinfo e ON e.empID = s.empID
WHERE e.empID IS NULL;

-- 5. Sanction design check: current application/schema permit one sanction per employee.
-- Mevcut uygulama/şema çalışan başına tek yaptırıma izin verir; iş kuralını doğrula.
SELECT empID, COUNT(*) AS row_count FROM sanctionsinfo GROUP BY empID HAVING COUNT(*) > 1;

-- 6. Negative monetary values and invalid rates.
-- Negatif parasal değerleri ve geçersiz kesinti oranlarını bul.
SELECT * FROM basicsalaryinfo WHERE hourlyPayment < 0 OR basicSalary < 0;
SELECT * FROM bonusinfo WHERE amount < 0;
SELECT * FROM deductioninfo WHERE rate < 0 OR rate > 100;
SELECT * FROM sanctionsinfo WHERE amount < 0;
SELECT * FROM salaryinfo
WHERE basicSalary < 0 OR overAmount < 0 OR totalEarnings < 0
   OR taxAmount < 0 OR insAmount < 0 OR sanAmount < 0
   OR totalDeductions < 0 OR netAmount < 0;

-- 7. Payroll formula consistency check; results need business-rule review.
-- Bordro formülü tutarlılık kontrolü; sonuçlar iş kuralına göre incelenmelidir.
SELECT id, empCode, salaryMonth,
       totalEarnings - totalDeductions AS calculated_net,
       netAmount AS stored_net
FROM salaryinfo
WHERE netAmount <> totalEarnings - totalDeductions;
