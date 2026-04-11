<?php
/**
 * ClientConfig
 *
 * Copyright 2011-2014 by Mark Hamstra <hello@markhamstra.com>
 *
 * ClientConfig is free software; you can redistribute it and/or modify it under the
 * terms of the GNU General Public License as published by the Free Software
 * Foundation; either version 2 of the License, or (at your option) any later
 * version.
 *
 * ClientConfig is distributed in the hope that it will be useful, but WITHOUT ANY
 * WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR
 * A PARTICULAR PURPOSE. See the GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along with
 * ClientConfig; if not, write to the Free Software Foundation, Inc., 59 Temple
 * Place, Suite 330, Boston, MA 02111-1307 USA
 *
 * @package clientconfig
 * @subpackage lexicon-sv
 * @author Joakim Nyman <hello@fractalwolfe.com>
 */

$_lang['clientconfig'] = 'Konfiguration';
$_lang['clientconfig.desc'] = 'Sätt och uppdatera webbsidans konfiguration.';
$_lang['clientconfig.add_setting'] = 'Lägg till inställning';
$_lang['clientconfig.update_setting'] = 'Uppdatera inställning';
$_lang['clientconfig.remove_setting'] = 'Radera inställning';
$_lang['clientconfig.remove_setting.confirm'] = 'Är du säker att du vill radera denna inställning?';
$_lang['clientconfig.add_group'] = 'Lägg till grupp';
$_lang['clientconfig.update_group'] = 'Uppdatera grupp';
$_lang['clientconfig.remove_group'] = 'Radera grupp';
$_lang['clientconfig.remove_group.confirm'] = 'Är du säker att du vill radera denna grupp? Alla inställningar i denna grupp kommer ej längre att vara synliga för klienten tills du lägger till dem i en annan grupp.';
$_lang['clientconfig.admin'] = 'Administratörsvy';
$_lang['clientconfig.adminpanel'] = 'Konfigurationens administratörspanel';
$_lang['clientconfig.cgsetting_err_ns_key'] = 'Nyckeln för inställningen är obligatorisk.';
$_lang['clientconfig.cgsetting_err_ae_key'] = 'En annan inställning finns redan med den här nyckeln.';
$_lang['clientconfig.description'] = 'Beskrivning';
$_lang['clientconfig.default'] = 'Standardvärde';
$_lang['clientconfig.error.noresults'] = 'Inga poster hittades.';
$_lang['clientconfig.filter_on_group'] = 'Filtrera enligt grupp';
$_lang['clientconfig.id'] = 'ID';
$_lang['clientconfig.is_required'] = 'Oblig.?';
$_lang['clientconfig.is_required.long'] = 'Inställningen är obligatorisk';
$_lang['clientconfig.group'] = 'Grupp';
$_lang['clientconfig.groups'] = 'Grupper';
$_lang['clientconfig.key'] = 'Nyckel';
$_lang['clientconfig.label'] = 'Etikett';
$_lang['clientconfig.no_configuration_yet'] = 'Ingen konfiguration tillgänglig';
$_lang['clientconfig.no_configuration_yet.desc'] = 'Det verkar som att det inte finns någon konfiguration uppsatt ännu. Om du är administratören för denna webbsida, vänligen <a href="http://rtfm.modx.com/display/ADDON/ClientConfig">följ den officiella dokumentationen</a> för att sätta upp en konfiguration för Er klient.';
$_lang['clientconfig.options'] = 'Fältalternativ';
$_lang['clientconfig.options.desc'] = 'För vissa fälttyper så som rullgardinslistor kan du ange alternativ. Separera olika alternativ med två lodstreck (||) och om du vill ha ett annat värde än det klienten ser kan du använda "etikett==värde". ';
$_lang['clientconfig.save_config'] = 'Spara konfiguration';
$_lang['clientconfig.sortorder'] = 'Sorteringsordning';
$_lang['clientconfig.settings'] = 'Inställningar';
$_lang['clientconfig.settings_count'] = 'Antal inställningar';
$_lang['clientconfig.value'] = 'Värde';
$_lang['clientconfig.xtype'] = 'Fälttyp';
$_lang['clientconfig.xtype.textfield'] = 'Textfält';
$_lang['clientconfig.xtype.textarea'] = 'Textområde';
$_lang['clientconfig.xtype.numberfield'] = 'Nummer';
$_lang['clientconfig.xtype.colorpalette'] = 'Färgväljare';
$_lang['clientconfig.xtype.xcheckbox'] = 'Kryssruta';
$_lang['clientconfig.xtype.datefield'] = 'Datum';
$_lang['clientconfig.xtype.timefield'] = 'Tid';
$_lang['clientconfig.xtype.combobox'] = 'Rullgardinslista';
$_lang['clientconfig.to_client_view'] = 'Till klientvyn';
$_lang['clientconfig.saved'] = 'Sparad';
$_lang['clientconfig.saved.text'] = 'Inställningarna har blivit sparade.';
$_lang['clientconfig.field_is_required'] = 'Detta alternativ kan inte lämnas tomt.';

// Multiselect field type
$_lang['clientconfig.xtype.multiselect'] = 'Flervalsruta';
$_lang['clientconfig.multiselect.search'] = 'Sök…';

$_lang['clientconfig.setting.multiselect_separator'] = 'Avgränsare för flerval';
$_lang['clientconfig.setting.multiselect_separator_desc'] = 'Tecknet som används för att sammanfoga valda värden när ett flervalsfält sparas i databasen. Standard: , (kommatecken)';
