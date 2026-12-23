// Exercise the exact inline handler emitted on Zen Cart's native Customers list.
const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const file = __dirname + '/../files/zc_plugins/BulkDeleteCustomers/v1.0.6/admin/includes/classes/observers/auto.bulk_delete_customers.php';
const script = fs.readFileSync(file, 'utf8').match(/<script>([\s\S]+?)<\/script>/)[1];
for (const size of [0, 1, 49, 50, 51, 75, 100, 200]) {
    const checkbox = () => ({
        checked: false,
        addEventListener(event, handler) { this[event] = handler; },
        click() { this.checked = !this.checked; this.change(); }
    });
    const all = checkbox();
    const boxes = Array.from({length: size}, checkbox);
    const submit = {};
    const document = {
        addEventListener(event, handler) { handler(); },
        getElementById(id) { return id === 'bdc_native_all' ? all : {querySelector: () => submit}; },
        querySelectorAll() { return boxes; }
    };
    vm.runInNewContext(script, {document});
    assert.equal(submit.disabled, true);
    if (!size) { assert.equal(all.disabled, true); continue; }
    for (let repeat = 0; repeat < 3; repeat++) {
        all.click();
        assert.ok(boxes.every((box, i) => box.checked === (i < 50)));
        assert.equal(all.checked, true);
        assert.equal(all.indeterminate, false);
        assert.equal(submit.disabled, false);
        all.click();
        assert.ok(boxes.every(box => !box.checked));
        assert.equal(submit.disabled, true);
    }
    if (size > 50) {
        boxes.slice(-50).forEach(box => box.click());
        assert.equal(all.checked, true);
        boxes[0].click();
        assert.equal(submit.disabled, true);
    }
}
console.log('Native customer selection tests passed.');
