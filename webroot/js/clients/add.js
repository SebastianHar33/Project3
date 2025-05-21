document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('agencyForm');
    const phoneInput = document.getElementById('phoneInput');
    console.log(phoneInput)

    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            let cleanedValue = this.value.replace(/[^\d]/g, ''); // 移除非数字
            if (cleanedValue.length > 10) {
                cleanedValue = cleanedValue.slice(0, 10); // 限制长度
            }
            
            // 只有当值实际改变时才更新，以避免不必要的DOM操作和可能的焦点问题
            if (this.value !== cleanedValue) {
                this.value = cleanedValue;
            }
        });
    }

    const modalEl = document.getElementById('duplicateModal');
    if (modalEl) {
        const bsModal = new bootstrap.Modal(modalEl);
        bsModal.show();

        document.getElementById('confirmAddBtn')?.addEventListener('click', function () {
            document.getElementById('confirmDuplicate').value = '1';
            bsModal.hide();
            form.submit();
        });

        document.getElementById('cancelAddBtn')?.addEventListener('click', function () {
            bsModal.hide();
        });
    }
});