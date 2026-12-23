<?php

declare(strict_types=1);

require_once __DIR__ . '/../libs/common.php';
require_once __DIR__ . '/../libs/local.php';

class PowrPilot extends IPSModuleStrict
{
    use PowrPilot\StubsCommonLib;
    use PowrPilotLocalLib;

    public function __construct(int $InstanceID)
    {
        parent::__construct($InstanceID);

        $this->CommonConstruct(__DIR__);
    }

    public function __destruct()
    {
        $this->CommonDestruct();
    }

    public function Create(): void
    {
        parent::Create();

        $this->RegisterPresentationProperty();

        $this->RegisterAttributeString('UpdateInfo', json_encode([]));
        $this->RegisterAttributeString('ModuleStats', json_encode([]));
    }

    public function GetCompatibleParents(): string
    {
        return '{"type": "require", "moduleIDs": ["{8062CF2B-600E-41D6-AD4B-1BA66C32D6ED}"]}';
    }

    private function CheckModuleUpdate(array $oldInfo, array $newInfo): array
    {
        $r = [];

        if ($this->version2num($oldInfo) < $this->version2num('1.3')) {
            $r[] = $this->Translate('Replace variableprofiles \'PowrPilot.KWh\' by \'PowrPilot.kWh\' and \'PowrPilot.KW\' by \'PowrPilot.kW\'');
        }

        return $r;
    }

    private function CompleteModuleUpdate(array $oldInfo, array $newInfo): string
    {
        if ($this->version2num($oldInfo) < $this->version2num('1.3')) {
            if (IPS_VariableProfileExists('PowrPilot.KWh')) {
                IPS_DeleteVariableProfile('PowrPilot.KWh');
            }
            if (IPS_VariableProfileExists('PowrPilot.KW')) {
                IPS_DeleteVariableProfile('PowrPilot.KW');
            }
            if ($this->UsePresentation() == false) {
                $this->InstallVarProfiles(false);
            }
        }

        return '';
    }

    public function Migrate(string $JSONData): string
    {
        parent::Migrate($JSONData);

        $data = $this->MigrateDecode($JSONData);
        if ($data == false) {
            return '';
        }
        $changed = $this->MigratePresentationProperty($data);
        return $changed ? $this->MigrateEncode($data) : '';
    }

    public function ApplyChanges(): void
    {
        parent::ApplyChanges();

        // Variablenprofile nur ohne Darstellungen anlegen; vorhandene bleiben erhalten
        if ($this->UsePresentation() == false) {
            $this->InstallVarProfiles(false);
        }

        $this->MaintainReferences();

        if ($this->CheckPrerequisites() != false) {
            $this->MaintainStatus(self::$IS_INVALIDPREREQUISITES);
            return;
        }

        if ($this->CheckUpdate() != false) {
            $this->MaintainStatus(self::$IS_UPDATEUNCOMPLETED);
            return;
        }

        if ($this->CheckConfiguration() != false) {
            $this->MaintainStatus(self::$IS_INVALIDCONFIG);
            return;
        }

        $vpos = 1;

        $this->CommonMaintainVariable('PurchasePower', $this->Translate('Energy purchase'), VARIABLETYPE_FLOAT, 'PowrPilot.kWh', $vpos++, true);
        $this->CommonMaintainVariable('PurchaseEnergy', $this->Translate('Power purchase'), VARIABLETYPE_FLOAT, 'PowrPilot.kW', $vpos++, true);

        $this->CommonMaintainVariable('DeliveryPower', $this->Translate('Energy delivery'), VARIABLETYPE_FLOAT, 'PowrPilot.kWh', $vpos++, true);
        $this->CommonMaintainVariable('DeliveryEnergy', $this->Translate('Power delivery'), VARIABLETYPE_FLOAT, 'PowrPilot.kW', $vpos++, true);

        $this->CommonMaintainVariable('Switch', $this->Translate('Switching output'), VARIABLETYPE_BOOLEAN, 'PowrPilot.Switch', $vpos++, true);

        $vpos = 100;

        $this->CommonMaintainVariable('LastMeasurement', $this->Translate('Last measurement'), VARIABLETYPE_INTEGER, '~UnixTimestamp', $vpos++, true);
        $this->CommonMaintainVariable('LastUpdate', $this->Translate('Last update'), VARIABLETYPE_INTEGER, '~UnixTimestamp', $vpos++, true);
        $this->CommonMaintainVariable('Uptime', $this->Translate('Uptime'), VARIABLETYPE_INTEGER, 'PowrPilot.sec', $vpos++, true);
        $this->CommonMaintainVariable('WifiStrength', $this->Translate('wifi-signal'), VARIABLETYPE_INTEGER, 'PowrPilot.Wifi', $vpos++, true);

        $this->MaintainStatus(IS_ACTIVE);
    }

    private function GetFormElements()
    {
        $formElements = $this->GetCommonFormElements('PowrPilot');

        if ($this->GetStatus() == self::$IS_UPDATEUNCOMPLETED) {
            return $formElements;
        }

        $formElements[] = $this->GetPresentationFormItem();

        $formElements = array_merge($formElements, $this->GetLoggingDebugFormElements());

        return $formElements;
    }

    private function GetFormActions()
    {
        $formActions = [];

        if ($this->GetStatus() == self::$IS_UPDATEUNCOMPLETED) {
            $formActions[] = $this->GetCompleteUpdateFormAction();

            $formActions[] = $this->GetInformationFormItem();
            $formActions[] = $this->GetReferencesFormAction();

            return $formActions;
        }

        $formActions[] = [
            'type'      => 'ExpansionPanel',
            'caption'   => 'Expert area',
            'expanded'  => false,
            'items'     => [
                $this->GetInstallVarProfilesFormItem(),
            ],
        ];

        $formActions[] = $this->GetReferencesFormAction();

        return $formActions;
    }

    private function LocalRequestAction($ident, $value)
    {
        $r = true;
        switch ($ident) {
            default:
                $r = false;
                break;
        }
        return $r;
    }

    public function RequestAction(string $ident, mixed $value): void
    {
        if ($this->LocalRequestAction($ident, $value)) {
            return;
        }
        if ($this->CommonRequestAction($ident, $value)) {
            return;
        }
        switch ($ident) {
            default:
                $this->SendDebug(__FUNCTION__, 'invalid ident ' . $ident, 0);
                break;
        }
    }

    public function ReceiveData(string $msg): string
    {
        $jmsg = $this->DataFlowDecode($msg);
        if ($jmsg == false) {
            $this->SendDebug(__FUNCTION__, 'unable to decode msg=' . $msg, 0);
            return '';
        }
        $data = (string) ($jmsg['Buffer'] ?? '');
        $client = ($jmsg['ClientIP'] ?? '') . ':' . ($jmsg['ClientPort'] ?? '');

        switch ((int) ($jmsg['Type'] ?? -1)) {
            case 0: /* Data */
                $this->SendDebug(__FUNCTION__, $client . ' => received: ' . $data, 0);
                $rdata = $this->GetMultiBuffer('Data');
                if (substr($data, -1) == chr(4)) {
                    $ndata = $rdata . substr($data, 0, -1);
                } else {
                    $ndata = $rdata . $data;
                }
                break;
            case 1: /* Connected */
                $this->SendDebug(__FUNCTION__, $client . ' => connected', 0);
                $ndata = '';
                break;
            case 2: /* Disconnected */
                $this->SendDebug(__FUNCTION__, $client . ' => disconnected', 0);
                $rdata = $this->GetMultiBuffer('Data');
                if ($rdata != '') {
                    $jdata = @json_decode($rdata, true);
                    if (is_array($jdata) == false) {
                        $this->SendDebug(__FUNCTION__, 'json_error=' . json_last_error_msg() . ', data=' . $rdata, 0);
                    } elseif ($this->CheckStatus() == self::$STATUS_INVALID) {
                        $this->SendDebug(__FUNCTION__, 'instance is inactive, skip', 0);
                    } else {
                        $this->ProcessData($jdata);
                    }
                }
                $ndata = '';
                break;
            default:
                $this->SendDebug(__FUNCTION__, 'unknown Type, jmsg=' . print_r($jmsg, true), 0);
                return '';
        }
        $this->SetMultiBuffer('Data', $ndata);

        return '';
    }

    private function ProcessData($jdata): void
    {
        $this->SendDebug(__FUNCTION__, 'data=' . print_r($jdata, true), 0);

        $modultyp = $this->GetArrayElem($jdata, 'modultyp', '');

        $systeminfo = $this->GetArrayElem($jdata, 'Systeminfo', '');
        $this->SendDebug(__FUNCTION__, 'Systeminfo=' . print_r($systeminfo, true), 0);

        $s = (string) $this->GetArrayElem($jdata, 'Systeminfo.zeitpunkt', '');
        if (preg_match('#^([0-9]+)\.([0-9]+)\.([0-9]+) /([0-9]+)h([0-9]+)$#', $s, $r)) {
            $tstamp = (int) strtotime($r[1] . '-' . $r[2] . '-' . $r[3] . ' ' . $r[4] . ':' . $r[5] . ':00');
            $this->SetValue('LastMeasurement', $tstamp);
        } else {
            $this->SendDebug(__FUNCTION__, 'unable to decode date "' . $s . '"', 0);
            $tstamp = 0;
        }

        $uptime = $this->GetArrayElem($jdata, 'Systeminfo.sec_seit_reset', '', $fnd);
        if ($fnd) {
            $this->SetValue('Uptime', (int) $uptime);
        }

        $rssi = $this->GetArrayElem($jdata, 'Systeminfo.WLAN_Signal_dBm', '', $fnd);
        if ($fnd) {
            $this->SetValue('WifiStrength', (int) $rssi);
        }

        $this->SendDebug(__FUNCTION__, 'modultyp=' . $modultyp . ', measure=' . date('d.m.Y H:i:s', $tstamp) . ', rssi=' . $rssi . ', uptime=' . $uptime . 's', 0);

        $name2ident = [
            'pp_kwh_bezug'  => 'PurchasePower',
            'pp_kw_bezug'   => 'PurchaseEnergy',
            'pp_kwh_abgabe' => 'DeliveryPower',
            'pp_kw_abgabe'  => 'DeliveryEnergy',
            'pp_d0_status'  => 'Switch',
        ];

        $vars = (array) $this->GetArrayElem($jdata, 'vars', []);
        $this->SendDebug(__FUNCTION__, 'vars=' . print_r($vars, true), 0);
        foreach ($vars as $var) {
            $name = $this->GetArrayElem($var, 'homematic_name', '');
            $value = $this->GetArrayElem($var, 'value', '');

            $found = false;
            $skip = false;

            if (isset($name2ident[$name])) {
                $ident = $name2ident[$name];
                if (in_array((string) $value, ['', 'inf', 'nan'])) {
                    $skip = true;
                } else {
                    $this->SetValue($ident, $value);
                }
                $found = true;
            }

            if ($found) {
                if ($skip) {
                    $this->SendDebug(__FUNCTION__, 'skip name=' . $name . ', ident=' . $ident . ', value=' . $value . ' => no value', 0);
                } else {
                    $this->SendDebug(__FUNCTION__, 'use name=' . $name . ', ident=' . $ident . ', value=' . $value, 0);
                }
            } else {
                $this->SendDebug(__FUNCTION__, 'ignore name=' . $name . ', value=' . $value, 0);
            }
        }

        $this->SetValue('LastUpdate', time());
    }
}
