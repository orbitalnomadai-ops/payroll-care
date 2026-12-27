-- Apply ONLY after reviewing Database/PHASE3_PREFLIGHT.sql on a verified backup/staging copy.
-- Yalnızca doğrulanmış bir yedek/test kopyasında PHASE3_PREFLIGHT.sql incelendikten sonra uygula.
-- Each ALTER fails if duplicate data already exists; resolve duplicates deliberately first.
-- Yinelenen veri varsa ALTER başarısız olur; önce tekrarları kontrollü biçimde çöz.

ALTER TABLE `basicsalaryinfo`
  ADD UNIQUE KEY `uq_basicsalaryinfo_grade` (`grade`);

ALTER TABLE `deductioninfo`
  ADD UNIQUE KEY `uq_deductioninfo_type` (`deductionTypes`);

ALTER TABLE `employeesinfo`
  ADD UNIQUE KEY `uq_employeesinfo_code` (`emp_code`),
  ADD UNIQUE KEY `uq_employeesinfo_email` (`email`);

ALTER TABLE `hrminfo`
  ADD UNIQUE KEY `uq_hrminfo_email` (`email`);

ALTER TABLE `salaryinfo`
  ADD UNIQUE KEY `uq_salaryinfo_employee_month` (`empCode`, `salaryMonth`);
