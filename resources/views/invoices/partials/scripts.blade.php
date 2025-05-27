<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
    $(function() {
        $("#client_name").autocomplete({
            source: "{{ route('clients.search') }}",
            minLength: 2,
            select: function(event, ui) {
                // Fill hidden client_id
                $("#client_id").val(ui.item.id);

                // Fill client details below
                $("#client-abn").text(ui.item.abn);
                $("#client-address").text(ui.item.address);
                $("#client-phone").text(ui.item.phone);
                $("#client-email").text(ui.item.email);
                $("#client-details").show();
            }
        });
    });
        // Add new client AJAX form
    $('#new-client-form').submit(function (e) {
        e.preventDefault();

        $.ajax({
                url: '/clients',
                method: 'POST',
                data: $('#new-client-form').serialize(),
                success: function (client) {
                    // success logic
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorList = '';
                        for (let field in errors) {
                            errorList += errors[field].join(', ') + '\n';
                        }
                        alert("Validation Errors:\n" + errorList);
                    } else {
                        alert('Failed to add client. Please try again.');
                    }
                }
            });
    });



       //Function to update total hours and amount for each item
        function updateItemDetails(index) {
            const startTime = document.querySelector(`input[name="items[${index}][start_time]"]`).value;
            const endTime = document.querySelector(`input[name="items[${index}][end_time]"]`).value;
            const rate = parseFloat(document.querySelector(`input[name="items[${index}][rate]"]`).value) || 0;
            const totalHoursInput = document.querySelector(`input[name="items[${index}][total_hours]"]`);
            const amountInput = document.querySelector(`input[name="items[${index}][amount]"]`);

            // Case 1: If start time and end time are provided, calculate total hours
            if (startTime && endTime) {
                const start = new Date(`1970-01-01T${startTime}Z`);
                const end = new Date(`1970-01-01T${endTime}Z`);

                let totalHours = (end - start) / (1000 * 60 * 60); // Time difference in hours
                if (totalHours < 0) totalHours += 24; // Adjust if end time is earlier than start time (overnight scenario)

                totalHoursInput.value = totalHours.toFixed(2); // Update total hours

                // Case 2: Calculate the amount after calculating total hours
                if (rate) {
                    amountInput.value = (totalHours * rate).toFixed(2); // Update amount
                }
            }
            // Case 3: If total hours are already provided, calculate the amount
            else if (totalHoursInput.value && rate) {
                const totalHours = parseFloat(totalHoursInput.value);
                amountInput.value = (totalHours * rate).toFixed(2); // Calculate amount
            }
            updateInvoiceTotals();
        }

        function updateInvoiceTotals() {
            let subtotal = 0;
            const itemRows = document.querySelectorAll('.item-row');

            itemRows.forEach((row, index) => {
                const amount = parseFloat(row.querySelector(`input[name="items[${index}][amount]"]`).value) || 0;
                subtotal += amount;
            });

            const taxRate = parseFloat(document.querySelector('input[name="tax_rate"]').value) || 0;
            const taxAmount = (subtotal * (taxRate / 100)).toFixed(2);
            const total = (subtotal + parseFloat(taxAmount)).toFixed(2);

            document.getElementById('sub-total').value = subtotal.toFixed(2);
            document.getElementById('tax-amount').value = taxAmount;
            document.getElementById('total').value = total;
        }

        document.addEventListener('DOMContentLoaded', function() {
            
            document.getElementById('add-item').addEventListener('click', function() {
                const index = document.querySelectorAll('.item-row').length;
                const newItemRow = `
                    <tr class="item-row mb-10" id="item-${index}">
                        <td><input type="text" name="items[${index}][description]"  class="form-control bottom-boder" placeholder="Description"></td>
                        <td><input type="text" name="items[${index}][name]" class="form-control bottom-boder" placeholder="Name"></td>
                        <td><input type="date" name="items[${index}][date]" class="form-control bottom-boder"></td>
                        <td><input type="time" name="items[${index}][start_time]" class="form-control" onchange="updateItemDetails(${index})"></td>
                        <td><input type="time" name="items[${index}][end_time]" class="form-control" onchange="updateItemDetails(${index})"></td>
                        <td><input type="number" name="items[${index}][total_hours]" step="0.01" class="form-control bottom-boder" placeholder="Total Hours" onchange="updateItemDetails(${index})"></td>
                        <td><input type="number" name="items[${index}][rate]" step="0.01" class="form-control" placeholder="Rate" onchange="updateItemDetails(${index})"></td>
                        <td><input type="number" name="items[${index}][amount]" step="0.01" class="form-control" placeholder="Amount" onchange="updateInvoiceTotals()" ></td>
                        <td><button type="button" class="remove-item btn btn-sm btn-danger" data-index="${index}">Remove</button></td>
                    </tr>
                `;
                document.getElementById('items-wrapper').insertAdjacentHTML('beforeend', newItemRow);
            });

            document.getElementById('items-wrapper').addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-item')) {
                    const index = e.target.dataset.index;
                    document.getElementById(`item-${index}`).remove();
                    updateInvoiceTotals();
                }
            });

            document.getElementById('client_id').addEventListener('change', function() {
                const clientId = this.value;
                if (clientId) {
                    fetch(`/clients/${clientId}`)
                        .then(response => response.json())
                        .then(data => {
                            // Update the "To" section with the selected client details
                            document.querySelector('.to-name').textContent = data.name;
                            document.querySelector('.to-email').textContent = data.email;
                            document.querySelector('.to-address').textContent = data.address;
                            document.querySelector('.to-phone').textContent = data.phone;
                        });
                }
            });

        });
</script>