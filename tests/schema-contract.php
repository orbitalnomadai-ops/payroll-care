<?php

declare(strict_types=1);

$schema = file_get_contents(__DIR__ . '/../Database/schema-only.sql');
if (!is_string($schema)) {
    throw new RuntimeException('Could not read PayrollCare database schema.');
}

$tables = [
    'basicsalaryinfo' => ['salID', 'grade', 'hourlyPayment', 'basicSalary'],
    'bonusinfo' => ['bonID', 'bonusType', 'amount'],
    'deductioninfo' => ['dedID', 'deductionTypes', 'rate'],
    'employeesinfo' => ['empID', 'emp_code', 'full_name', 'email', 'password'],
    'hrminfo' => ['hrmId', 'username', 'email', 'password'],
    'salaryinfo' => ['id', 'empCode', 'empName', 'salaryMonth', 'totalEarnings', 'totalDeductions', 'netAmount'],
    'sanctionsinfo' => ['sanID', 'emp_code', 'description', 'amount', 'empID'],
    'saved_sessions' => ['id', 'email', 'session_data'],
];

foreach ($tables as $table => $columns) {
    if (!preg_match('/CREATE TABLE `?' . preg_quote($table, '/') . '`?\s*\((.*?)\) ENGINE=/si', $schema, $match)) {
        throw new RuntimeException("Missing table definition: {$table}");
    }
    foreach ($columns as $column) {
        if (!preg_match('/^\s*`' . preg_quote($column, '/') . '`\s+/m', $match[1])) {
            throw new RuntimeException("Missing {$table}.{$column}");
        }
    }
}

foreach (['uq_employeesinfo_email', 'uq_hrminfo_email', 'uq_salaryinfo_employee_month'] as $indexName) {
    if (strpos($schema, $indexName) === false) {
        throw new RuntimeException("Missing expected unique index: {$indexName}");
    }
}

echo "PayrollCare schema contract tests passed for 8 tables and key application columns.\n";
