<?php

declare(strict_types=1);

namespace WebArts\RecordEditMode\EventListener;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\TypoScript\IncludeTree\Event\BeforeLoadedUserTsConfigEvent;

/**
 * Erzwingt die Benutzereinstellung «Use quick editing for records in the layout module»
 * (Kontext-Panel, TYPO3 >= 14.2) für alle Backend-Benutzer über User TSconfig
 * (setup.override). Überschriebene Einstellungen zeigt TYPO3 in den
 * Benutzereinstellungen als nicht änderbar an.
 */
#[AsEventListener(identifier: 'record-edit-mode/apply')]
final class ApplyRecordEditMode
{
    /**
     * Schlüssel der Benutzereinstellung. Der Core nennt das Label
     * "contextual_record_edit"; zur Sicherheit werden beide Schreibweisen
     * gesetzt, ein nicht verwendeter Schlüssel hat keine Wirkung.
     */
    private const SETTING_KEYS = ['contextualRecordEdit', 'contextual_record_edit'];

    public function __construct(
        private readonly ExtensionConfiguration $extensionConfiguration,
    ) {}

    public function __invoke(BeforeLoadedUserTsConfigEvent $event): void
    {
        $config = $this->getConfiguration();
        $mode = (string)($config['mode'] ?? 'classic');

        if ($mode !== 'classic' && $mode !== 'quick') {
            return; // Benutzer entscheiden selbst
        }

        if ((bool)($config['excludeAdmins'] ?? false) && $this->isAdmin()) {
            return;
        }

        $value = $mode === 'quick' ? 1 : 0;
        $lines = [];
        foreach ($this->getSettingKeys() as $key) {
            $lines[] = 'setup.override.' . $key . ' = ' . $value;
        }
        $event->addTsConfig(implode("\n", $lines));
    }

    /**
     * Ermittelt den tatsächlichen Schlüssel aus der Definition der Benutzereinstellungen,
     * ergänzt um die bekannten Schreibweisen.
     *
     * @return list<string>
     */
    private function getSettingKeys(): array
    {
        $keys = self::SETTING_KEYS;
        foreach ($GLOBALS['TYPO3_USER_SETTINGS']['columns'] ?? [] as $key => $column) {
            $label = (string)($column['label'] ?? '');
            if (str_contains($label, 'contextual_record_edit') || str_contains(strtolower((string)$key), 'contextual')) {
                $keys[] = (string)$key;
            }
        }
        return array_values(array_unique($keys));
    }

    private function isAdmin(): bool
    {
        $user = $GLOBALS['BE_USER'] ?? null;
        return is_object($user) && method_exists($user, 'isAdmin') && $user->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    private function getConfiguration(): array
    {
        try {
            $config = $this->extensionConfiguration->get('record_edit_mode');
        } catch (\Throwable) {
            $config = [];
        }
        return is_array($config) && $config !== [] ? $config : ['mode' => 'classic', 'excludeAdmins' => '0'];
    }
}
