<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class RegistrationCodes extends BaseConfig
{
    /** Valid Staff ID numbers for the 'staff' role */
    public array $studentIds = [
        'STF-0001', 'STF-0002', 'STF-0003',
        'STF-0004', 'STF-0005', 'STF-0006',
    ];

    /** Valid Manager ID numbers for the 'manager' role */
    public array $teacherIds = [
        'MGR-001', 'MGR-002', 'MGR-003',
    ];

    /** Secret code required to register as SuperAdmin */
    public string $adminCode = 'SMRO@SUPERADMIN2024';
}
