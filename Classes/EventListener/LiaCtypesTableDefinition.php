<?php

declare(strict_types=1);

namespace LIA\LiaMulticolumnwizard\EventListener;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Database\Event\AlterTableDefinitionStatementsEvent;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

/**
 * Adds the column tx_lia_multicolumnwizard to the lia_ctypes table only while lia_ctypes is
 * installed.
 *
 * In ext_tables.sql the definition applied unconditionally: projects that had removed
 * lia_ctypes kept a remnant table tx_liactypes_domain_model_ctypes without uid, pid or any
 * other field, which the database compare could never drop.
 */
#[AsEventListener('lia-multicolumnwizard/lia-ctypes-table-definition')]
final readonly class LiaCtypesTableDefinition
{
    private const SQL = <<<'SQL'
        CREATE TABLE tx_liactypes_domain_model_ctypes (
            tx_lia_multicolumnwizard mediumtext
        );
        SQL;

    public function __invoke(AlterTableDefinitionStatementsEvent $event): void
    {
        if (!ExtensionManagementUtility::isLoaded('lia_ctypes')) {
            return;
        }
        $event->addSqlData(self::SQL);
    }
}
