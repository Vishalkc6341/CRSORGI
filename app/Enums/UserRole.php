<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'ADMIN';
    case OPERATOR = 'OPERATOR';
    case SUPER_DISTRIBUTOR = 'SuperDistributor';
    case DISTRIBUTOR = 'Distributor';
    case CHILD_OP = 'CHILDOP';
    case MOBILE_EMAIL = 'MOBILE_EMAIL';
    case DEMOGRAPHIC = 'Demographic';
    case LL_TEST_PASS = 'LLTestPass';
    case DATA_MANAGER_OP = 'dataManagerOP';
    case PAN_OPERATOR = 'panOperator';

    /**
     * Get all role values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get role display name
     */
    public function getDisplayName(): string
    {
        return match($this) {
            self::ADMIN => 'Admin',
            self::OPERATOR => 'Retailer',
            self::SUPER_DISTRIBUTOR => 'Super Distributor',
            self::DISTRIBUTOR => 'Distributor',
            self::CHILD_OP => 'Child Enrollment',
            self::MOBILE_EMAIL => 'All Mobile & Email Pending',
            self::DEMOGRAPHIC => 'Demographic Update',
            self::LL_TEST_PASS => 'LL Test Pass',
            self::DATA_MANAGER_OP => 'Data Manager Operator',
            self::PAN_OPERATOR => 'Pan Card Operator',
           
        };
    }

	/**
	 * Get a stable numeric id for the role
	 */
	public function id(): int
	{
		return match ($this) {
			self::ADMIN => 1,
			self::OPERATOR => 2,
			self::SUPER_DISTRIBUTOR => 3,
			self::DISTRIBUTOR => 4,
			self::CHILD_OP => 5,
			self::MOBILE_EMAIL => 6,
			self::DEMOGRAPHIC => 7,
			self::LL_TEST_PASS => 8,
			self::DATA_MANAGER_OP => 9,
			self::PAN_OPERATOR => 10,
		};
	}

	/**
	 * Lookup role by numeric id
	 */
	public static function fromId(int $id): ?self
	{
		return match ($id) {
			1 => self::ADMIN,
			2 => self::OPERATOR,
			3 => self::SUPER_DISTRIBUTOR,
			4 => self::DISTRIBUTOR,
			5 => self::CHILD_OP,
			6 => self::MOBILE_EMAIL,
			7 => self::DEMOGRAPHIC,
			8 => self::LL_TEST_PASS,
			9 => self::DATA_MANAGER_OP,
			10 => self::PAN_OPERATOR,
			default => null,
		};
	}

    /**
     * Get roles for dropdown options
     */
    public static function getDropdownOptions(): array
    {
        $options = [];
        foreach (self::cases() as $role) {
            $options[] = [
                'value' => $role->value,
                'label' => $role->getDisplayName()
            ];
        }
        return $options;
    }

	/**
	 * Get roles for dropdown options using numeric ids
	 */
	public static function getDropdownOptionsById(): array
	{
		$options = [];
		foreach (self::cases() as $role) {
			$options[] = [
				'value' => $role->id(),
				'label' => $role->getDisplayName()
			];
		}
		return $options;
	}

    /**
     * Check if role is admin level
     */
    public function isAdminLevel(): bool
    {
        return in_array($this, [
            self::ADMIN,
        ]);
    }

    /**
     * Check if role is operator level
     */
    public function isOperatorLevel(): bool
    {
        return in_array($this, [
            self::OPERATOR,
            self::CHILD_OP,
            self::MOBILE_EMAIL,
            self::DEMOGRAPHIC,
            self::LL_TEST_PASS,
            self::DATA_MANAGER_OP,
            self::PAN_OPERATOR
        ]);
    }

    /**
     * Check if role is distributor level
     */
    public function isDistributorLevel(): bool
    {
        return in_array($this, [
            self::SUPER_DISTRIBUTOR,
            self::DISTRIBUTOR
        ]);
    }
}
