/**
 * Ledger Validation Helper
 * Ensures Manual Voucher No. contains only numeric digits (0-9).
 */

export const VOUCHER_NO_ERROR =
    "Manual Voucher No. must contain only numeric digits (no letters or special characters).";

/**
 * Strip all non-digit characters from an input event and sync form.voucher_no.
 *
 * @param {Event} event
 * @param {Object} form
 */
export function sanitizeVoucherNoInput(event, form) {
    const cleaned = event.target.value.replace(/[^0-9]/g, "");
    if (event.target.value !== cleaned) {
        event.target.value = cleaned;
    }
    form.voucher_no = cleaned;
    if (form.errors?.voucher_no) {
        form.clearErrors("voucher_no");
    }
}

/**
 * Validate that voucher_no (if provided) contains only numeric digits.
 *
 * @param {Object} form
 * @returns {boolean}
 */
export function validateVoucherNo(form) {
    if (form.voucher_no !== "" && form.voucher_no !== null && form.voucher_no !== undefined) {
        if (!/^[0-9]+$/.test(String(form.voucher_no))) {
            form.setError("voucher_no", VOUCHER_NO_ERROR);
            return false;
        }
    }
    return true;
}
