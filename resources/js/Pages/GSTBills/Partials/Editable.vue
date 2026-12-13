<template>
    <div class="mt-5 bg-purple-700 rounded-md position-relative py-2 px-3">
        <h2 class="text-sm font-medium text-center text-white font-weight-bolder mb-0">
            INVOICE
        </h2>
        <span class="text-white cursor-pointer top-2 right-3 position-absolute" @click="toggleproductCard">
            <i class="fa-solid fa-bullseye fa-lg"></i>
        </span>
    </div>

    <transition name="slide-fade">
        <div v-if="showproductCard">
            <div class="rounded-lg shadow table-responsive" style="min-height: 240px;">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>S.NO.</th>
                            <th>Description of Product</th>
                            <th>HSN Code</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th v-if="props.company?.firm_type !== 'IT'">Weight</th>
                            <th>Rate</th>
                            <th>Taxable Value</th>
                            <th>GST %</th>
                            <th>GST Amount</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(row, rowIndex) in tableData" :key="`row-${rowIndex}`">
                            <td>{{ rowIndex + 1 }}</td>

                            <!-- Description of Product -->
                            <td>
                                <ProductAutocomplete
                                    v-model="tableData[rowIndex][0]"
                                    :products="props.products"
                                    placeholder="Enter or select product"
                                    @select-product="(item) => selectProduct(rowIndex, item)"
                                    @keydown-tab="handleTabNavigation($event, rowIndex, 0)"
                                />
                            </td>

                            <!-- HSN Code with Autocomplete -->
                            <td class="position-relative">
                                <input
                                    type="text"
                                    :value="row[1]"
                                    @input="handleHsnInput(rowIndex, $event)"
                                    @focus="showDropdown[rowIndex] = true"
                                    @blur="handleHsnBlur(rowIndex)"
                                    @keydown.tab="handleTabNavigation($event, rowIndex, 1)"
                                    @keydown.enter="selectFirstHsnResult(rowIndex)"
                                    @keydown.escape="hideHsnDropdown(rowIndex)"
                                    class="form-control border-0 p-1"
                                    placeholder="Enter HSN Code"
                                    autocomplete="off"
                                    :ref="el => setFieldRef(`hsn-${rowIndex}`, el)"
                                />

                                <!-- Dropdown -->
                                <div
                                    v-if="showDropdown[rowIndex] && hsnResults[rowIndex] && hsnResults[rowIndex].length > 0"
                                    class="dropdown-menu show position-absolute w-100"
                                    style="top: 100%; z-index: 1000; max-height: 200px; overflow-y: auto;"
                                >
                                    <div
                                        v-for="(item, index) in hsnResults[rowIndex]"
                                        :key="item.code"
                                        @mousedown.prevent="selectHsnCode(rowIndex, item)"
                                        class="dropdown-item cursor-pointer hover-item"
                                        :class="{ 'active': index === 0 }"
                                        style="font-size: 12px; padding: 8px 12px;"
                                    >
                                        <strong>{{ item.code }}</strong> - {{ item.description }}
                                    </div>
                                </div>
                            </td>

                            <!-- Quantity -->
                            <td>
                                <input
                                    type="number"
                                    step="0.01"
                                    :value="row[2]"
                                    @input="updateCell(rowIndex, 2, $event)"
                                    @keydown.tab="handleTabNavigation($event, rowIndex, 2)"
                                    class="form-control border-0 p-1"
                                    placeholder="0"
                                    :ref="el => setFieldRef(`quantity-${rowIndex}`, el)"
                                />
                            </td>

                            <!-- Unit -->
                            <td>
                                <input
                                    type="text"
                                    :value="row[3]"
                                    @input="updateCell(rowIndex, 3, $event)"
                                    @keydown.tab="handleTabNavigation($event, rowIndex, 3)"
                                    class="form-control border-0 p-1"
                                    placeholder="Enter unit"
                                    :ref="el => setFieldRef(`unit-${rowIndex}`, el)"
                                />
                            </td>

                            <!-- Weight -->
                            <td v-if="props.company?.firm_type !== 'IT'">
                                <input
                                    type="number"
                                    step="0.01"
                                    :value="row[4]"
                                    @input="updateCell(rowIndex, 4, $event)"
                                    @keydown.tab="handleTabNavigation($event, rowIndex, 4)"
                                    class="form-control border-0 p-1"
                                    placeholder="0"
                                    :ref="el => setFieldRef(`weight-${rowIndex}`, el)"
                                />
                            </td>

                            <!-- Rate -->
                            <td>
                                <input
                                    type="number"
                                    step="0.01"
                                    :value="row[5]"
                                    @input="updateCell(rowIndex, 5, $event)"
                                    @keydown.tab="handleTabNavigation($event, rowIndex, 5)"
                                    class="form-control border-0 p-1"
                                    placeholder="0"
                                    :ref="el => setFieldRef(`rate-${rowIndex}`, el)"
                                />
                            </td>

                            <!-- Taxable Value (calculated) -->
                            <td class="text-end">{{ calculateTaxableValue(rowIndex) }}</td>

                            <!-- GST Percentage -->
                            <td>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    max="100"
                                    :value="row[6]"
                                    @input="handleGstPercentageInput(rowIndex, $event)"
                                    @keydown.tab="handleTabNavigation($event, rowIndex, 6)"
                                    class="form-control border-0 p-1"
                                    placeholder="0"
                                    :ref="el => setFieldRef(`gst-percentage-${rowIndex}`, el)"
                                />
                            </td>

                            <!-- GST Amount -->
                            <td>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    :value="row[7]"
                                    @input="handleGstAmountInput(rowIndex, $event)"
                                    @keydown.tab="handleTabNavigation($event, rowIndex, 7)"
                                    class="form-control border-0 p-1"
                                    placeholder="0"
                                    :ref="el => setFieldRef(`gst-amount-${rowIndex}`, el)"
                                />
                            </td>

                            <!-- Subtotal Amount (calculated) -->
                            <td class="text-end">{{ calculateSubtotalAmount(rowIndex) }}</td>

                            <td>
                                <span class="cursor-pointer badge rounded-pill text-bg-primary me-2" @click="addRow(rowIndex)">
                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                </span>
                                <span
                                    class="cursor-pointer badge rounded-pill text-bg-danger"
                                    @click="removeRow(rowIndex)"
                                    v-if="tableData.length > 1"
                                >
                                    <i class="fa fa-minus" aria-hidden="true"></i>
                                </span>
                            </td>
                        </tr>

                        <!-- Totals Row -->
                        <tr class="table-info">
                            <td colspan="5" class="text-end font-bold">TOTALS:</td>
                            <td v-if="props.company?.firm_type !== 'IT'" class="font-bold text-end">{{ calculateTotalWeight() }}</td>
                            <td></td>
                            <td class="font-bold text-end">{{ calculateTotalTaxableValue() }}</td>
                            <td></td>
                            <td class="font-bold text-end">{{ calculateTotalGstAmount() }}</td>
                            <td class="font-bold text-end">{{ calculateGrandTotal() }}</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button class="text-white btn btn-info text-bold mt-3" @click="submitForm">
                Submit
            </button>
        </div>
    </transition>
</template>

<script setup>
import { ref, reactive, nextTick } from "vue";
import { useForm } from "@inertiajs/vue3";
import axios from 'axios';
import ProductAutocomplete from "@/Components/ProductAutocomplete.vue";

const props = defineProps({
    company: Object,
    products: { type: Array, default: () => [] },
});

const form = useForm({});

// Initial table data - [Description, HSN, Quantity, Unit, Weight, Rate, GST_Percentage, GST_Amount]
const tableData = ref([["", "", 0, "", 0, 0, 0, 0]]);
const invoicedetails = ref([]);
const showproductCard = ref(true);

// HSN Code search related
const hsnResults = ref({});
const showDropdown = ref({});
const searchTimeout = ref(null);

// Field references for focus management
const fieldRefs = ref({});

// Set field references
const setFieldRef = (key, el) => {
    if (el) {
        fieldRefs.value[key] = el;
    }
};

// Toggle product card
const toggleproductCard = () => {
    showproductCard.value = !showproductCard.value;
};

// Handle tab navigation between fields
const handleTabNavigation = (event, rowIndex, currentField) => {
    // Define the field order for navigation
    const fieldOrder = ['description', 'hsn', 'quantity', 'unit', 'weight', 'rate', 'gst-percentage', 'gst-amount'];
    const currentFieldIndex = fieldOrder.indexOf(fieldOrder[currentField]);

    if (event.shiftKey) {
        // Shift+Tab - go to previous field
        event.preventDefault();
        focusPreviousField(rowIndex, currentField);
    } else {
        // Tab - go to next field
        event.preventDefault();
        focusNextField(rowIndex, currentField);
    }
};

// Focus next field
const focusNextField = (rowIndex, currentField) => {
    const fieldNames = ['description', 'hsn', 'quantity', 'unit', 'weight', 'rate', 'gst-percentage', 'gst-amount'];

    if (currentField < fieldNames.length - 1) {
        // Move to next field in same row
        const nextFieldKey = `${fieldNames[currentField + 1]}-${rowIndex}`;
        nextTick(() => {
            if (fieldRefs.value[nextFieldKey]) {
                fieldRefs.value[nextFieldKey].focus();
            }
        });
    } else if (rowIndex < tableData.value.length - 1) {
        // Move to first field of next row
        const nextFieldKey = `${fieldNames[0]}-${rowIndex + 1}`;
        nextTick(() => {
            if (fieldRefs.value[nextFieldKey]) {
                fieldRefs.value[nextFieldKey].focus();
            }
        });
    } else {
        // Add new row and focus first field
        addRow(rowIndex);
        nextTick(() => {
            const newRowIndex = rowIndex + 1;
            const firstFieldKey = `${fieldNames[0]}-${newRowIndex}`;
            if (fieldRefs.value[firstFieldKey]) {
                fieldRefs.value[firstFieldKey].focus();
            }
        });
    }
};

// Focus previous field
const focusPreviousField = (rowIndex, currentField) => {
    const fieldNames = ['description', 'hsn', 'quantity', 'unit', 'weight', 'rate', 'gst-percentage', 'gst-amount'];

    if (currentField > 0) {
        // Move to previous field in same row
        const prevFieldKey = `${fieldNames[currentField - 1]}-${rowIndex}`;
        nextTick(() => {
            if (fieldRefs.value[prevFieldKey]) {
                fieldRefs.value[prevFieldKey].focus();
            }
        });
    } else if (rowIndex > 0) {
        // Move to last field of previous row
        const prevFieldKey = `${fieldNames[fieldNames.length - 1]}-${rowIndex - 1}`;
        nextTick(() => {
            if (fieldRefs.value[prevFieldKey]) {
                fieldRefs.value[prevFieldKey].focus();
            }
        });
    }
};

// Update cell with proper type conversion
const updateCell = (rowIndex, cellIndex, event) => {
    let value = event.target.value;

    // Convert numeric fields to numbers
    if ([2, 4, 5, 6, 7].includes(cellIndex)) {
        const numValue = parseFloat(value);
        value = isNaN(numValue) ? 0 : numValue;
    }

    // Update the data
    tableData.value[rowIndex][cellIndex] = value;

    // Trigger recalculation for quantity, rate changes
    if ([2, 5].includes(cellIndex)) {
        recalculateGst(rowIndex);
    }
};

// Handle HSN Code input with debouncing
const handleHsnInput = async (rowIndex, event) => {
    const query = event.target.value;
    updateCell(rowIndex, 1, event);

    // Clear previous timeout
    if (searchTimeout.value) {
        clearTimeout(searchTimeout.value);
    }

    // If query is empty, hide dropdown
    if (!query.trim()) {
        showDropdown.value[rowIndex] = false;
        hsnResults.value[rowIndex] = [];
        return;
    }

    // Debounce search - wait 300ms after user stops typing
    searchTimeout.value = setTimeout(async () => {
        try {
            const response = await axios.get('/hsn/search', {
                params: { q: query }
            });

            hsnResults.value[rowIndex] = response.data;
            showDropdown.value[rowIndex] = true;
        } catch (error) {
            console.error('Error searching HSN codes:', error);
            hsnResults.value[rowIndex] = [];
        }
    }, 300);
};

// Handle HSN blur with delay for dropdown selection
const handleHsnBlur = (rowIndex) => {
    setTimeout(() => {
        showDropdown.value[rowIndex] = false;
    }, 200);
};

// Hide HSN dropdown
const hideHsnDropdown = (rowIndex) => {
    showDropdown.value[rowIndex] = false;
};

// Select first HSN result on Enter
const selectFirstHsnResult = (rowIndex) => {
    if (hsnResults.value[rowIndex] && hsnResults.value[rowIndex].length > 0) {
        selectHsnCode(rowIndex, hsnResults.value[rowIndex][0]);
    }
};

// Select HSN Code from dropdown
const selectHsnCode = (rowIndex, item) => {
    tableData.value[rowIndex][1] = item.code;
    showDropdown.value[rowIndex] = false;
    hsnResults.value[rowIndex] = [];

    // Focus next field
    nextTick(() => {
        const nextFieldKey = `quantity-${rowIndex}`;
        if (fieldRefs.value[nextFieldKey]) {
            fieldRefs.value[nextFieldKey].focus();
        }
    });
};

const selectProduct = (rowIndex, item) => {
    tableData.value[rowIndex][0] = item.name;
    if (item.hsn_code) {
        tableData.value[rowIndex][1] = item.hsn_code;
    }
};

// Handle GST Percentage input
const handleGstPercentageInput = (rowIndex, event) => {
    updateCell(rowIndex, 6, event);
    recalculateGstFromPercentage(rowIndex);
};

// Handle GST Amount input
const handleGstAmountInput = (rowIndex, event) => {
    updateCell(rowIndex, 7, event);
    recalculateGstFromAmount(rowIndex);
};

// Recalculate GST from percentage
const recalculateGstFromPercentage = (rowIndex) => {
    const gstPercentage = parseFloat(tableData.value[rowIndex][6]) || 0;
    const taxableValue = parseFloat(calculateTaxableValue(rowIndex)) || 0;
    const gstAmount = (taxableValue * gstPercentage) / 100;
    tableData.value[rowIndex][7] = parseFloat(gstAmount.toFixed(2));
};

// Recalculate GST from amount
const recalculateGstFromAmount = (rowIndex) => {
    const gstAmount = parseFloat(tableData.value[rowIndex][7]) || 0;
    const taxableValue = parseFloat(calculateTaxableValue(rowIndex)) || 0;

    if (taxableValue > 0) {
        const gstPercentage = (gstAmount / taxableValue) * 100;
        tableData.value[rowIndex][6] = parseFloat(gstPercentage.toFixed(2));
    }
};

// Recalculate GST when quantity or rate changes
const recalculateGst = (rowIndex) => {
    const gstPercentage = parseFloat(tableData.value[rowIndex][6]) || 0;
    if (gstPercentage > 0) {
        recalculateGstFromPercentage(rowIndex);
    }
};

// Add new row
const addRow = (rowIndex) => {
    const newRow = ["", "", 0, "", 0, 0, 0, 0];
    tableData.value.splice(rowIndex + 1, 0, newRow);

    // Update field references for new row
    nextTick(() => {
        // The refs will be automatically created when the new row renders
    });
};

// Remove row
const removeRow = (rowIndex) => {
    if (tableData.value.length > 1) {
        tableData.value.splice(rowIndex, 1);

        // Clean up references and dropdown data
        Object.keys(fieldRefs.value).forEach(key => {
            if (key.includes(`-${rowIndex}`)) {
                delete fieldRefs.value[key];
            }
        });

        delete hsnResults.value[rowIndex];
        delete showDropdown.value[rowIndex];
    }
};

// Calculate taxable value for a row
const calculateTaxableValue = (rowIndex) => {
    const quantity = parseFloat(tableData.value[rowIndex][2]) || 0;
    const rate = parseFloat(tableData.value[rowIndex][5]) || 0;
    return (quantity * rate).toFixed(2);
};

// Calculate subtotal amount (Taxable Value + GST Amount)
const calculateSubtotalAmount = (rowIndex) => {
    const taxableValue = parseFloat(calculateTaxableValue(rowIndex)) || 0;
    const gstAmount = parseFloat(tableData.value[rowIndex][7]) || 0;
    return (taxableValue + gstAmount).toFixed(2);
};

// Calculate total weight
const calculateTotalWeight = () => {
    return tableData.value
        .reduce((total, row) => total + (parseFloat(row[4]) || 0), 0)
        .toFixed(2);
};

// Calculate total taxable value
const calculateTotalTaxableValue = () => {
    return tableData.value
        .reduce((total, row, index) => total + parseFloat(calculateTaxableValue(index)), 0)
        .toFixed(2);
};

// Calculate total GST amount
const calculateTotalGstAmount = () => {
    return tableData.value
        .reduce((total, row) => total + (parseFloat(row[7]) || 0), 0)
        .toFixed(2);
};

// Calculate grand total (sum of all subtotals)
const calculateGrandTotal = () => {
    return tableData.value
        .reduce((total, row, index) => total + parseFloat(calculateSubtotalAmount(index)), 0)
        .toFixed(2);
};

// Submit form
const submitForm = () => {
    const invoiceNoValue = document.getElementById("invoice_no")?.value || "";
    const customer = document.getElementById("customer")?.value || "";
    const company = document.getElementById("company")?.value || "";
    const vehical_no = document.getElementById("vehical_no")?.value || "";

    // Fields for potential new customer creation
    const customer_name = document.getElementById("customer_name")?.value || "";
    const mobile = document.getElementById("mobile")?.value || "";
    const address = document.getElementById("address")?.value || "";
    const email = document.getElementById("email")?.value || "";
    const gst = document.getElementById("gst")?.value || "";
    const country_id = document.getElementById("gst_customer_country_id")?.value || "";
    const state_id = document.getElementById("gst_customer_state_id")?.value || "";

    // Validate required fields (Vehicle No is optional for IT firms)
    const isITFirm = props.company?.firm_type?.toString().toUpperCase() === 'IT';
    if (!invoiceNoValue || !company || (!vehical_no && !isITFirm)) {
        const missingFields = ['Invoice No', 'Company'];
        if (!isITFirm) missingFields.push('Vehicle No');
        alert(`Please fill in all required fields (${missingFields.join(', ')})`);
        return;
    }

    // Validate table data
    const hasValidData = tableData.value.some(row =>
        row[0].trim() !== '' || row[1].trim() !== '' || parseFloat(row[2]) > 0
    );

    if (!hasValidData) {
        alert('Please add at least one item to the invoice');
        return;
    }

    invoicedetails.value[0] = {
        invoice: invoiceNoValue,
        customer: customer,
        company: company,
        vehical_no: vehical_no,
        totalWeight: calculateTotalWeight(),
        totalTaxableValue: calculateTotalTaxableValue(),
        totalGstAmount: calculateTotalGstAmount(),
        grandTotal: calculateGrandTotal(),
        // Pass manual details for new customer creation
        customer_name: customer_name,
        mobile: mobile,
        address: address,
        email: email,
        gst: gst,
        country_id: country_id || null,
        state_id: state_id || null,
    };

    form.post(
        route("gst.customer.store.bill", {
            invoicedata: tableData.value,
            invoicedetails: invoicedetails.value,
        }),
        {
            preserveScroll: true,
        }
    );
};
</script>

<style scoped>
.font-bold {
    font-weight: 700;
}

.hover-item:hover {
    background-color: #f8f9fa;
}

.dropdown-menu {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.dropdown-item.active {
    background-color: #007bff;
    color: white;
}

.cursor-pointer {
    cursor: pointer;
}

.table-info {
    background-color: #d1ecf1 !important;
}

.text-end {
    text-align: right;
}

/* Custom scrollbar for dropdown */
.dropdown-menu::-webkit-scrollbar {
    width: 6px;
}

.dropdown-menu::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.dropdown-menu::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

.dropdown-menu::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Remove focus outline from inputs */
.form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    border-color: #80bdff;
}
</style>
