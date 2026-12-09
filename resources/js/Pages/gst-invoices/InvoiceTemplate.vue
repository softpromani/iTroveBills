<template>

    <Head title="GST Tax Invoice" />
    <div class="no-print p-3 bg-light border-bottom sticky-top d-flex align-items-center justify-content-center">
        <button @click="printInvoice" class="btn btn-dark mx-2">
            <i class="fa fa-print mr-2"></i> Print Invoice
        </button>
        <button @click="exportToPDF" class="btn btn-outline-dark mx-2">
            <i class="fa fa-download mr-2"></i> Download PDF
        </button>
        <Link :href="route('gst.invoice.list')" class="btn btn-outline-secondary mx-2">
            <i class="fa fa-arrow-left mr-2"></i> Back to List
        </Link>
    </div>

    <div class="invoice-wrapper py-4 px-2">
        <div class="invoice-container shadow-sm mx-auto bg-white border-2 border-dark">
            <!-- Header Title -->
            <div class="text-center font-weight-bold border-bottom border-dark py-2 bg-light invoice-title">
                GST INVOICE
            </div>

            <!-- Top Section: Seller and Metadata -->
            <div class="row no-gutters border-bottom border-dark">
                <!-- Seller Details (Left) -->
                <div class="col-6 border-right border-dark p-3 min-vh-15">
                    <div class="d-flex align-items-start mb-2">
                        <div v-if="props.invoice.company.logo" class="logo-container mr-3">
                            <img :src="`/${props.invoice.company.logo}`" class="seller-logo" alt="Logo" />
                        </div>
                        <div>
                            <h5 class="company-name mb-1 font-weight-bold">{{ props.invoice.company.company_name }}</h5>
                            <div class="address-box details-text">
                                {{ props.invoice.company.address }}<br>
                                GSTIN/UIN: <strong>{{ props.invoice.company.gstin }}</strong><br>
                                E-Mail: {{ props.invoice.company.email }}<br>
                                Phone: {{ props.invoice.company.mobile }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Invoice Metadata (Right) -->
                <div class="col-6 no-gutters">
                    <div class="row no-gutters h-100">
                        <div class="col-6 border-right border-dark p-2">
                            <label class="meta-label">Invoice No.</label>
                            <div class="meta-value font-weight-bold">{{ props.invoice.invoice_number }}</div>
                        </div>
                        <div class="col-6 p-2">
                            <label class="meta-label">Dated</label>
                            <div class="meta-value font-weight-bold">{{ formatDate(props.invoice.invoice_date) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Middle Section: Buyer / Consignee / Dispatch -->
            <div class="row no-gutters border-bottom border-dark">
                <!-- Consignee / Buyer Details (Left) -->
                <div class="col-6 border-right border-dark">
                    <div class="p-2 min-vh-12">
                        <label class="meta-label">Buyer (Bill & Ship to)</label>
                        <div class="font-weight-bold details-title">{{ props.invoice.customer.company_name }}</div>
                        <div class="address-box details-text">
                            <template v-if="props.invoice.customer.address">
                                {{ props.invoice.customer.address }}<br v-if="!isByCash" />
                            </template>
                            <template v-if="!isByCash">
                                GST/TPIN/TIN NO: <strong>{{ props.invoice.customer.gstin ?? "No ID/TPIN/TIN NO"
                                    }}</strong><br>
                                Phone: <strong>{{ props.invoice.customer.mobile }}</strong>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Dispatch Details (Right) -->
                <div class="col-6 no-gutters h-100">
                    <div class="row no-gutters border-bottom border-dark h-50" v-if="props.invoice.company.firm_type !== 'IT' && !isByCash">
                        <div class="col-6 border-right border-dark p-2">
                            <label class="meta-label">Total Weight</label>
                            <div class="meta-value">{{ props.invoice.total_weight ?? "" }}</div>
                        </div>
                        <div class="col-6 p-2">
                            <label class="meta-label">No. OF PACKAGES</label>
                            <div class="meta-value">{{ props.invoice.no_packets ?? "No Packs" }}</div>
                        </div>
                    </div>
                    <div class="row no-gutters border-dark h-50" v-if="props.invoice.company.firm_type !== 'IT' && !isByCash">
                        <div class="col-6 border-right border-dark p-2">
                            <label class="meta-label">Dispatched through</label>
                            <div class="meta-value">{{ props.invoice.dispatched_through || "-" }}</div>
                        </div>
                        <div class="col-6 p-2">
                            <label class="meta-label">Vehicle No.</label>
                            <div class="meta-value">{{ props.invoice.vehicle_no }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Item Table -->
            <div class="item-table-container">
                <table class="table border-0 mb-0 item-table">
                    <thead>
                        <tr class="bg-light text-center small font-weight-bold row-border-bottom">
                            <th rowspan="2" width="40" class="border-right border-dark align-middle">Sl. No.</th>
                            <th rowspan="2" class="border-right border-dark text-left align-middle">Description Of Goods</th>
                            <th rowspan="2" width="90" class="border-right border-dark align-middle">HSN Code</th>
                            <th rowspan="2" width="75" class="border-right border-dark align-middle">Qnty</th>
                            <th rowspan="2" width="80" class="border-right border-dark align-middle">Rate</th>
                            <th rowspan="2" width="95" class="border-right border-dark align-middle">Taxable Value</th>
                            <template v-if="isIgst">
                                <th colspan="2" class="border-dark border-bottom align-middle">IGST</th>
                            </template>
                            <template v-else>
                                <th colspan="2" class="border-right border-dark border-bottom align-middle">CGST</th>
                                <th colspan="2" class="border-dark align-middle">SGST</th>
                            </template>
                        </tr>
                        <tr class="bg-light text-center small font-weight-bold row-border-bottom">
                            <template v-if="isIgst">
                                <th width="50" class="border-right border-dark">Rate</th>
                                <th width="95" class="border-dark">AMOUNT</th>
                            </template>
                            <template v-else>
                                <th width="50" class="border-right border-dark">Rate</th>
                                <th width="80" class="border-right border-dark">AMOUNT</th>
                                <th width="50" class="border-right border-dark">Rate</th>
                                <th width="80" class="border-dark">AMOUNT</th>
                            </template>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in props.invoice.invoiceitems" :key="item.id" class="item-row">
                            <td class="text-center border-right border-dark">{{ index + 1 }}</td>
                            <td class="border-right border-dark">
                                <strong>{{ item.desc_product }}</strong>
                            </td>
                            <td class="text-center border-right border-dark">{{ item.hsn_code }}</td>
                            <td class="text-right border-right border-dark" style="white-space: nowrap;">
                                <strong>{{ item.quantity }} {{ item.unit || 'PCS' }}</strong>
                            </td>
                            <td class="text-right border-right border-dark">{{ formatCurrency(item.rate) }}</td>
                            <td class="text-right border-right border-dark">
                                {{ formatCurrency(item.rate * item.quantity) }}
                            </td>
                            <template v-if="isIgst">
                                <td class="text-center border-right border-dark">{{ formatGstRate(item.gst_percentage) }}%</td>
                                <td class="text-right border-dark">{{ formatCurrency(item.gst_amount) }}</td>
                            </template>
                            <template v-else>
                                <td class="text-center border-right border-dark">{{ formatGstRate(item.gst_percentage / 2) }}%</td>
                                <td class="text-right border-right border-dark">{{ formatCurrency(item.gst_amount / 2) }}</td>
                                <td class="text-center border-right border-dark">{{ formatGstRate(item.gst_percentage / 2) }}%</td>
                                <td class="text-right border-dark">{{ formatCurrency(item.gst_amount / 2) }}</td>
                            </template>
                        </tr>
                    </tbody>
                    <tfoot class="row-border-top">
                        <tr class="font-weight-bold total-bold">
                            <td class="text-right border-right border-dark" colspan="3">TOTALS</td>
                            <td class="text-right border-right border-dark">{{ calculateTotalQty() }}</td>
                            <td class="border-right border-dark"></td>
                            <td class="text-right border-right border-dark" style="white-space: nowrap;">₹{{ formatAmount(calculateTotalTaxable()) }}</td>
                            <template v-if="isIgst">
                                <td class="border-right border-dark"></td>
                                <td class="text-right border-dark" style="white-space: nowrap;">₹{{ formatAmount(calculateTotalTax()) }}</td>
                            </template>
                            <template v-else>
                                <td class="border-right border-dark"></td>
                                <td class="text-right border-right border-dark" style="white-space: nowrap;">₹{{ formatAmount(calculateTotalTax() / 2) }}</td>
                                <td class="border-right border-dark"></td>
                                <td class="text-right border-dark" style="white-space: nowrap;">₹{{ formatAmount(calculateTotalTax() / 2) }}</td>
                            </template>
                        </tr>
                        <tr class="font-weight-bold total-bold border-top border-dark">
                            <td class="text-right border-right border-dark" :colspan="isIgst ? 7 : 9">
                                {{ isIgst ? 'Total (Taxable Value + IGST)' : 'Total ( Taxable Value+CGST+SGST+IGST)' }}
                            </td>
                            <td class="text-right font-weight-bold" style="white-space: nowrap;">₹{{ formatAmount(getRawTotal()) }}</td>
                        </tr>
                        <tr class="font-weight-bold total-bold border-top border-dark">
                            <td class="text-right border-right border-dark" :colspan="isIgst ? 7 : 9">R/Off</td>
                            <td class="text-right font-weight-bold" style="white-space: nowrap;">{{ formatRoundOff(getRoundOffAmount()) }}</td>
                        </tr>
                        <tr class="font-weight-bold total-bold border-top border-dark">
                            <td class="text-right border-right border-dark" :colspan="isIgst ? 7 : 9">Invoice Total</td>
                            <td class="text-right font-weight-bold" style="white-space: nowrap;">₹{{ formatAmount(getGrandTotal()) }}</td>
                        </tr>
                        <tr v-if="amountInWords">
                            <td :colspan="isIgst ? 8 : 10" class="text-right x-small font-weight-bold border-top border-dark">
                                Total Rupees: {{ amountInWords }} Only
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Amount in Words Section -->
            <div class="border-top border-dark p-2 text-uppercase">
                <div class="row no-gutters">
                    <div class="col-8">
                        <div class="x-small font-weight-bold">Amount Chargeable (in words):</div>
                        <div class="font-weight-bold amount-words mb-0">INR {{ amountInWords }} Only</div>
                    </div>
                    <div class="col-4 text-right small italic font-weight-bold">
                        E. & O.E
                    </div>
                </div>
            </div>

            <!-- HSN Summary Table -->
            <div class="hsn-summary-container border-top border-dark">
                <table class="table table-bordered border-dark mb-0 x-small tax-summary-table">
                    <thead>
                        <tr class="bg-light text-center font-weight-bold">
                            <th rowspan="2" class="border-dark align-middle">HSN/SAC</th>
                            <th rowspan="2" class="border-dark align-middle">Taxable Value</th>
                            <template v-if="isIgst">
                                <th colspan="2" class="border-dark">Integrated Tax (IGST)</th>
                            </template>
                            <template v-else>
                                <th colspan="2" class="border-dark">Central Tax</th>
                                <th colspan="2" class="border-dark">State Tax</th>
                            </template>
                            <th rowspan="2" class="border-dark align-middle">Total Tax Amount</th>
                        </tr>
                        <tr class="bg-light text-center font-weight-bold">
                            <template v-if="isIgst">
                                <th class="border-dark">Rate</th>
                                <th class="border-dark">Amount</th>
                            </template>
                            <template v-else>
                                <th class="border-dark">Rate</th>
                                <th class="border-dark">Amount</th>
                                <th class="border-dark">Rate</th>
                                <th class="border-dark">Amount</th>
                            </template>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="hsn in getHsnSummary()" :key="hsn.hsn" class="text-center">
                            <td class="border-dark">{{ hsn.hsn }}</td>
                            <td class="border-dark text-right font-weight-bold">{{ formatAmount(hsn.taxable) }}</td>
                            <template v-if="isIgst">
                                <td class="border-dark">{{ formatGstRate(hsn.rate) }}%</td>
                                <td class="border-dark text-right">{{ formatAmount(hsn.tax) }}</td>
                            </template>
                            <template v-else>
                                <td class="border-dark">{{ formatGstRate(hsn.rate / 2) }}%</td>
                                <td class="border-dark text-right">{{ formatAmount(hsn.tax / 2) }}</td>
                                <td class="border-dark">{{ formatGstRate(hsn.rate / 2) }}%</td>
                                <td class="border-dark text-right">{{ formatAmount(hsn.tax / 2) }}</td>
                            </template>
                            <td class="border-dark text-right font-weight-bold">{{ formatAmount(hsn.tax) }}</td>
                        </tr>
                        <tr class="font-weight-bold text-center bg-light">
                            <td class="border-dark text-right">Total</td>
                            <td class="border-dark text-right font-weight-bold">{{ formatAmount(calculateTotalTaxable()) }}</td>
                            <template v-if="isIgst">
                                <td class="border-dark"></td>
                                <td class="border-dark text-right font-weight-bold">{{ formatAmount(calculateTotalTax()) }}</td>
                            </template>
                            <template v-else>
                                <td class="border-dark"></td>
                                <td class="border-dark text-right font-weight-bold">{{ formatAmount(calculateTotalTax() / 2) }}</td>
                                <td class="border-dark"></td>
                                <td class="border-dark text-right font-weight-bold">{{ formatAmount(calculateTotalTax() / 2) }}</td>
                            </template>
                            <td class="border-dark text-right font-weight-bold">{{ formatAmount(calculateTotalTax()) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="p-2 border-top border-dark x-small text-uppercase">
                <div class="mb-0"><span class="font-weight-bold">Tax Amount (in words) :</span> <strong>INR {{
                    taxAmountInWords }} Only</strong></div>
            </div>

            <!-- Declaration and Signature -->
            <div class="row no-gutters border-top border-dark">
                <!-- Declaration (Left) -->
                <div class="col-7 border-right border-dark p-3 x-small">
                    <div class="row no-gutters mb-3 bank-details">
                        <div class="col-12 font-weight-bold mb-1 border-bottom border-dark border-dotted pb-1">Company's
                            Bank Details</div>
                        <div class="col-4">Bank Name</div>
                        <div class="col-8">: <strong>{{ props.invoice.company.bank_name || '-' }}</strong></div>
                        <div class="col-4">A/c No.</div>
                        <div class="col-8">: <strong>{{ props.invoice.company.bank_account_no || '-' }}</strong></div>
                        <div class="col-4">Branch & IFSC Code</div>
                        <div class="col-8">: {{ props.invoice.company.bank_branch || 'Main' }} & <strong>{{
                            props.invoice.company.bank_ifsc || '-' }}</strong></div>
                    </div>
                    <div class="mb-1"><u>Declaration:</u></div>
                    <div class="text-justify line-height-tight">
                        We declare that this invoice shows the actual price of the goods described and that all
                        particulars are true and correct.
                        Interest @ 18% p.a. will be charged if payment is not made within the due date.
                        Subject to {{ props.invoice.company.city || "Local" }} Jurisdiction.
                    </div>
                </div>

                <!-- Company Signature (Right) -->
                <div class="col-5 p-2 text-right d-flex flex-column justify-content-between min-vh-15">
                    <div class="small font-weight-bold text-center">for {{ props.invoice.company.company_name }}</div>
                    <div class="signature-space">
                        <img v-if="props.invoice.company.sign" :src="`/${props.invoice.company.sign}`" class="sign-img"
                            alt="Authorized Signatory" />
                    </div>
                    <div class="small font-weight-bold text-center border-top border-dark pt-1">Authorized Signatory
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center small mt-2 no-print font-weight-bold">
            This is a Computer Generated Tax Invoice.
        </div>
    </div>
</template>

<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import { ref, computed, onMounted } from "vue";

const props = defineProps({
    invoice: Object,
});

const isByCash = computed(() => {
    const companyName = props.invoice.customer?.company_name || '';
    const name = props.invoice.customer?.name || '';
    return companyName.trim().toUpperCase().includes('BY CASH') || name.trim().toUpperCase().includes('BY CASH');
});

const isIgst = computed(() => {
    const compCountry = props.invoice.company?.country_id;
    const compState = props.invoice.company?.state_id;
    const custCountry = props.invoice.customer?.country_id;
    const custState = props.invoice.customer?.state_id;

    if (compCountry && custCountry && Number(compCountry) !== Number(custCountry)) {
        return true;
    }
    if (compState && custState && Number(compState) !== Number(custState)) {
        return true;
    }
    return false;
});

const printInvoice = () => { window.print(); };
const exportToPDF = () => { window.print(); };

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
};

const formatAmount = (amount) => {
    return parseFloat(amount || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
};

const formatCurrency = (val) => { return parseFloat(val || 0).toFixed(2); };

const calculateTotalQty = () => {
    return props.invoice.invoiceitems?.reduce((sum, item) => sum + parseFloat(item.quantity || 0), 0) || 0;
};

// HSN Calculation logic
const getHsnSummary = () => {
    const summary = {};
    props.invoice.invoiceitems?.forEach(item => {
        const hsn = item.hsn_code || 'N/A';
        const rate = parseFloat(item.gst_percentage || 0);
        const taxable = parseFloat(item.rate * item.quantity);
        const tax = (taxable * rate) / 100;

        if (!summary[hsn]) {
            summary[hsn] = { hsn, taxable: 0, tax: 0, rate };
        }
        summary[hsn].taxable += taxable;
        summary[hsn].tax += tax;
    });
    return Object.values(summary);
};

const calculateTotalTaxable = () => getHsnSummary().reduce((sum, hsn) => sum + hsn.taxable, 0);
const calculateTotalTax = () => getHsnSummary().reduce((sum, hsn) => sum + hsn.tax, 0);

// Round Off logic (Rule: <= 0.50 rounds down, > 0.50 rounds up)
const calculateRoundOff = (val) => {
    const rawVal = parseFloat(val || 0);
    const integerPart = Math.floor(rawVal);
    const decimalPart = Math.round((rawVal - integerPart) * 100) / 100;

    let roundedTotal = integerPart;
    let roundOffAmt = 0;

    if (decimalPart === 0) {
        roundedTotal = integerPart;
        roundOffAmt = 0;
    } else if (decimalPart <= 0.50) {
        roundedTotal = integerPart;
        roundOffAmt = -decimalPart;
    } else {
        roundedTotal = integerPart + 1;
        roundOffAmt = Math.round((1 - decimalPart) * 100) / 100;
    }

    return {
        roundedTotal,
        roundOffAmt
    };
};

const getRawTotal = () => {
    return parseFloat(props.invoice.subtotal_amount || (calculateTotalTaxable() + calculateTotalTax()));
};

const getGrandTotal = () => {
    return calculateRoundOff(getRawTotal()).roundedTotal;
};

const getRoundOffAmount = () => {
    return calculateRoundOff(getRawTotal()).roundOffAmt;
};

const formatRoundOff = (amt) => {
    const val = parseFloat(amt || 0);
    if (val === 0) return "0.00";
    if (val > 0) return "+" + val.toFixed(2);
    return val.toFixed(2);
};

const formatGstRate = (rate) => {
    const val = parseFloat(rate || 0);
    return (val % 1 === 0) ? val.toString() : val.toFixed(2);
};

const states = {
    "01": "Jammu & Kashmir", "02": "Himachal Pradesh", "03": "Punjab", "04": "Chandigarh", "05": "Uttarakhand",
    "06": "Haryana", "07": "Delhi", "08": "Rajasthan", "09": "Uttar Pradesh", "10": "Bihar",
    "11": "Sikkim", "12": "Arunachal Pradesh", "13": "Nagaland", "14": "Manipur", "15": "Mizoram",
    "16": "Tripura", "17": "Meghalaya", "18": "Assam", "19": "West Bengal", "20": "Jharkhand",
    "21": "Odisha", "22": "Chhattisgarh", "23": "Madhya Pradesh", "24": "Gujarat", "25": "Daman & Diu",
    "26": "Dadra & Nagar Haveli", "27": "Maharashtra", "28": "Andhra Pradesh (Old)", "29": "Karnataka", "30": "Goa",
    "31": "Lakshadweep", "32": "Kerala", "33": "Tamil Nadu", "34": "Puducherry", "35": "Andaman & Nicobar Islands",
    "36": "Telangana", "37": "Andhra Pradesh (New)", "38": "Ladakh"
};

const getStateName = (gstin) => {
    if (!gstin || gstin.length < 2) return "N/A";
    return states[gstin.substring(0, 2)] || "Other State";
};

// Words logic
const amountInWords = ref("");
const taxAmountInWords = ref("");
const rupeeWords = ["", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine"];
const tensWords = ["", "Ten", "Twenty", "Thirty", "Forty", "Fifty", "Sixty", "Seventy", "Eighty", "Ninety"];
const teensWords = ["Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eighteen", "Nineteen"];

const convertToWordsRecursive = (amount) => {
    if (amount === 0) return "Zero";
    if (amount < 0) return "";
    if (amount < 10) return rupeeWords[amount];
    else if (amount < 20) return teensWords[amount - 10];
    else if (amount < 100) return tensWords[Math.floor(amount / 10)] + (amount % 10 !== 0 ? " " + rupeeWords[amount % 10] : "");
    else if (amount < 1000) return rupeeWords[Math.floor(amount / 100)] + " Hundred" + (amount % 100 !== 0 ? " " + convertToWordsRecursive(amount % 100) : "");
    else if (amount < 100000) return convertToWordsRecursive(Math.floor(amount / 1000)) + " Thousand" + (amount % 1000 !== 0 ? " " + convertToWordsRecursive(amount % 1000) : "");
    else if (amount < 10000000) return convertToWordsRecursive(Math.floor(amount / 100000)) + " Lakh" + (amount % 100000 !== 0 ? " " + convertToWordsRecursive(amount % 100000) : "");
    else return convertToWordsRecursive(Math.floor(amount / 10000000)) + " Crore" + (amount % 10000000 !== 0 ? " " + convertToWordsRecursive(amount % 10000000) : "");
};

const getWords = (total) => {
    const amountVal = parseFloat(total || 0);
    if (amountVal === 0) return "Zero Rupees";
    const amountValue = Math.floor(amountVal);
    const decimalPart = Math.round((amountVal - amountValue) * 100);
    let words = amountValue > 0 ? convertToWordsRecursive(amountValue) + " Rupees" : "";
    let pWords = decimalPart > 0 ? convertToWordsRecursive(decimalPart) + " Paise" : "";
    if (words && pWords) return words + " and " + pWords;
    return words || pWords || "Zero Rupees";
};

onMounted(() => {
    taxAmountInWords.value = getWords(props.invoice.tax_amount || calculateTotalTax());
    amountInWords.value = getWords(getGrandTotal());
});
</script>

<style scoped>
.invoice-wrapper {
    background-color: #f0f2f5;
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.invoice-container {
    max-width: 850px;
    color: #000;
    font-size: 15px;
    margin-bottom: 20px;
}

.border-2 {
    border-width: 2px !important;
}

.company-name {
    font-size: 1.6rem;
    text-transform: uppercase;
    color: #000;
    line-height: 1.2;
}

.amount-words {
    font-size: 14px;
    font-weight: 800;
}

.total-bold {
    font-weight: 800 !important;
    font-size: 13px !important;
    white-space: nowrap;
}

.invoice-title {
    font-size: 1.8rem;
    letter-spacing: 2px;
    font-weight: 900 !important;
}

.details-title {
    font-size: 1.2rem;
    margin-top: 2px;
}

.details-text {
    font-size: 16px;
    line-height: 1.4;
}

.logo-container {
    width: 70px;
    flex-shrink: 0;
    display: flex;
    align-items: start;
    justify-content: center;
    padding-left: 5px;
}

.seller-logo {
    max-width: 100%;
    max-height: 90px;
    height: auto;
    object-fit: contain;
}

.meta-label {
    font-size: 0.85rem;
    color: #000;
    text-transform: uppercase;
    margin-bottom: 2px;
    font-weight: 700;
}

.meta-value {
    font-size: 1.05rem;
}

.min-vh-12 {
    min-height: 110px;
    overflow: hidden;
}

.min-vh-15 {
    min-height: 140px;
}

.address-box {
    line-height: 1.4;
    word-break: break-word;
    overflow-wrap: break-word;
}

.item-table {
    table-layout: fixed;
    width: 100%;
    border-collapse: collapse;
    border-bottom: 2px solid #000;
}

.item-table th,
.item-table td {
    padding: 4px 6px;
    font-size: 15px;
    line-height: 1.2;
}

.item-row {
    height: 30px;
    vertical-align: top;
}

.row-border-bottom {
    border-bottom: 2px solid #000;
}

.row-border-top {
    border-top: 2px solid #000;
}

.tax-summary-table th,
.tax-summary-table td {
    padding: 1px 4px !important;
    font-size: 11px !important;
}

.x-small {
    font-size: 13px !important;
    line-height: 1.3;
}

.italic {
    font-style: italic;
}

.sign-img {
    max-height: 85px;
    width: auto;
}

.signature-space {
    flex-grow: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

.border-dotted {
    border-style: dotted !important;
}

.bank-details {
    font-size: 16px !important;
}

@media print {
    .no-print {
        display: none !important;
    }

    body,
    .invoice-wrapper {
        background: white !important;
        padding: 0 !important;
    }

    .invoice-container {
        width: 100% !important;
        max-width: none !important;
        border: 2px solid black !important;
        box-shadow: none !important;
        margin: 0 !important;
        font-size: 13px;
    }

    .border-dark {
        border-color: black !important;
    }

    .row-border-bottom,
    .row-border-top,
    .border-bottom,
    .border-top,
    .border-right,
    .border-left {
        border-color: black !important;
        border-style: solid !important;
    }

    .border-print {
        border-bottom: 1px solid black !important;
    }

    * {
        color: #000 !important;
    }
}
</style>
