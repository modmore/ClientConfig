// Run with: node tests/manager-translations.js
// Exercise the real manager form builder with the controller's data format.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const ClientConfig = {
    page: {}, isAdmin: false, reqAsterisk: '*',
    data: [{
        id: 1, label: 'Darstellung', description: 'Darstellung bearbeiten',
        items: [{
            key: 'font', xtype: 'modx-combo', label: 'Schrift', description: 'Schrift auswählen',
            is_required: true, value: 'italic', default: 'normal',
            options: '%website.normal==normal||%website.italic==italic',
            optionData: [['normal', 'Normal'], ['italic', 'Kursiv || mit == Zeichen']]
        }]
    }]
};
const context = {
    ClientConfig, MODx: { Component: function () {}, config: {} },
    Ext: {
        extend(target, parent, methods) { Object.assign(target.prototype, methods); },
        reg() {}, each(items, fn) { items.forEach(fn); }, iterate(items, fn) { items.forEach(fn); },
        data: { ArrayStore: function (config) { Object.assign(this, config); } }
    }
};
vm.runInNewContext(fs.readFileSync(require.resolve('../assets/components/clientconfig/js/mgr/sections/home.js'), 'utf8'), context);
const tabs = ClientConfig.page.Home.prototype.getTabs.call({});
const fields = tabs[0].items[1].items;
const select = fields[0];
assert.equal(tabs[0].title, 'Darstellung');
assert.equal(tabs[0].items[0].html, '<p>Darstellung bearbeiten</p>');
assert.equal(select.fieldLabel, 'Schrift*');
assert.equal(fields[1].text, 'Schrift auswählen');
assert.equal(select.name, 'font');
assert.equal(select.hiddenName, 'font');
assert.equal(select.value, 'italic');
assert.equal(select.valueField, 'value');
assert.equal(select.displayField, 'label');
assert.deepEqual(select.store.data, ClientConfig.data[0].items[0].optionData);
assert.equal(select.store.data.length, 2);
console.log('Passed manager form translation checks.');
