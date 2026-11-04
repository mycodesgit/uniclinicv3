<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-center"
    };
    $(document).ready(function() {
        $('#adPVisit').submit(function(event) {
            event.preventDefault();
            var formData = $(this).serialize();

            $.ajax({
                url: "{{ route('appointment.walkinconsult.store') }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    if(response.success) {
                        toastr.success(response.message);
                        //console.log(response);
                        $(document).trigger('pvisitAdded');
                        $('#centermodalwalkinconsult').modal('hide');
                        $('#adPVisit')[0].reset();
                    } else {
                        toastr.error(response.message);
                        console.log(response);
                    }
                },
                error: function(xhr, status, error, message) {
                    var errorMessage = xhr.responseText ? JSON.parse(xhr.responseText).message : 'An error occurred';
                    toastr.error(errorMessage);
                }
            });
        });

        const walkinId = @json($emp_ID);

        var dataTable = $('#consultationEmpTable').DataTable({
            "ajax": {
                "url": "{{ route('getwalkinempconsult.walkin', ['emp_ID' => '__ID__']) }}".replace('__ID__', walkinId),
                "type": "GET",
            },
            // "bFilter": true,
			// "sDom": 'fBtlpi',  
			// "ordering": true,
			// "language": {
			// 	search: ' ',
			// 	sLengthMenu: '_MENU_',
			// 	searchPlaceholder: "Search",
			// 	sLengthMenu: 'Row Per Page _MENU_ Entries',
			// 	info: "_START_ - _END_ of _TOTAL_ items",
			// 	paginate: {
			// 		next: '<i class="ti ti-arrow-right"></i>',
			// 		previous: '<i class="ti ti-arrow-left text-body"></i> '
			// 	},
			// },
			// "scrollX": false,         // Enable horizontal scrolling
			// "scrollCollapse": true,  // Adjust table size when the scroll is used
			// "responsive": true,
			// "autoWidth": false,
            // "info": true,
            destroy: true,
            info: true,
            responsive: true,
            lengthChange: true,
            searching: true,
            paging: true,
            "columns": [
                { 
                    data: null,
                    render: function(data, type, row) {
                        var firstname = data.fname;
                        var middleInitial = data.mname ? data.mname.substr(0, 1) + '.' : '';
                        // Only display ext if it's not null, not 'N/A', and not empty
                        var suffix = (data.suffix && data.suffix !== 'N/A') ? ' ' + data.suffix : '';
                        var lastNameWithExt = data.lname + suffix;
                        return firstname + ' ' + middleInitial + ' ' + lastNameWithExt;
                    }
                },
                { data: 'date',
                    render: function (data, type, row) {
                        if (type === 'display') {
                            return moment(data).format('MMMM D, YYYY');
                        } else {
                            return data;
                        }
                    }
                },
                {
                    data: 'time',
                    render: function(data, type, row) {
                        if (type === 'display' && data) {
                            return moment(data, 'HH:mm').format('hh:mm A');
                        }
                        return data;
                    }
                },
                { data: 'complaintname' },
                { data: 'treatment' },
                { data: 'medicinename' },
                { data: 'qty' },
                { 
                    data: 'id',
                    render: function(data, type, row) {
                        if (type === 'display') {
                            return `
                                <button type="button"
                                    class="btn btn-sm btn-success btn-walkineditconsult mr-1 text-light"
                                    data-id="${row.id}"
                                    title="View Forms">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button"
                                    class="btn btn-sm btn-danger btn-deletewalkin mr-1"
                                    value="${data}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            `;
                        } else {
                            return data;
                        }
                    },
                },
            ],
            "createdRow": function (row, data, index) {
                $(row).attr('id', 'tr-' + data.id); 
            }
        });
        $(document).on('pvisitAdded', function() {
            dataTable.ajax.reload();
        });
    });

    $(document).ready(function () {
        const $dynamicFields = $('#dynamic-fields');
        const template = document.getElementById('medicine-row-template');

        // Initialize Select2 on existing row on page load
        $dynamicFields.find('.select2bs4').select2({ width: '100%' });

        function toggleRemoveButton() {
            const rowCount = $dynamicFields.find('.medicine-row').length;
            if (rowCount > 1) {
                $('.remove-button, #myremove').show();
            } else {
                $('.remove-button, #myremove').hide();
            }
        }

        // ADD BUTTON CLICK
        $(document).on('click', '.add-button', function (e) {
            e.preventDefault();

            // 1. Clone template content
            const clone = template.content.cloneNode(true);
            $dynamicFields.append(clone);

            // 2. Find the last appended row & initialize Select2 on it
            const $newRow = $dynamicFields.find('.medicine-row').last();
            $newRow.find('.select2bs4').select2({ width: '100%' });

            // 3. Update remove button visibility
            toggleRemoveButton();
        });

        // REMOVE BUTTON CLICK
        $(document).on('click', '.remove-button, #myremove', function (e) {
            e.preventDefault();

            const $rows = $dynamicFields.find('.medicine-row');
            if ($rows.length > 1) {
                const $lastRow = $rows.last();
                const $select = $lastRow.find('.select2bs4');

                // Safely destroy Select2 before removing element from DOM
                if ($select.data('select2')) {
                    $select.select2('destroy');
                }

                $lastRow.remove();
            }

            toggleRemoveButton();
        });

        // Initial check
        toggleRemoveButton();
    });

    $(document).ready(function() {
        $('#adPReferral').submit(function(event) {
            event.preventDefault();
            var formData = $(this).serialize();

            $.ajax({
                url: "{{route('appointment.walkinreferral.store') }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    if(response.success) {
                        toastr.success(response.message);
                        console.log(response);
                        $(document).trigger('referralAdded');
                        $('#centermodalwalkinreferral').modal('hide');
                        $('textarea[name="reasonrefer"]').val('');
                        $('textarea[name="tentdiagnose"]').val('');
                        $('textarea[name="treatmentmedgiven"]').val('');
                    } else {
                        toastr.error(response.message);
                        console.log(response);
                    }
                },
                error: function(xhr, status, error, message) {
                    var errorMessage = xhr.responseText ? JSON.parse(xhr.responseText).message : 'An error occurred';
                    toastr.error(errorMessage);
                }
            });
        });

        const walkinId = @json($emp_ID);
        
        var dataTable = $('#referlistEmptab').DataTable({
            "ajax": {
                "url": "{{ route('getwalkinempreferral.walkin', ['emp_ID' => '__ID__']) }}".replace('__ID__', walkinId),
                "type": "GET",
            },
            // "bFilter": true,
			// "sDom": 'fBtlpi',  
			// "ordering": true,
			// "language": {
			// 	search: ' ',
			// 	sLengthMenu: '_MENU_',
			// 	searchPlaceholder: "Search",
			// 	sLengthMenu: 'Row Per Page _MENU_ Entries',
			// 	info: "_START_ - _END_ of _TOTAL_ items",
			// 	paginate: {
			// 		next: '<i class="ti ti-arrow-right"></i>',
			// 		previous: '<i class="ti ti-arrow-left text-body"></i> '
			// 	},
			// },
			// "scrollX": false,         // Enable horizontal scrolling
			// "scrollCollapse": true,  // Adjust table size when the scroll is used
			// "responsive": true,
			// "autoWidth": false,
            // "info": true,
            destroy: true,
            info: true,
            responsive: true,
            lengthChange: true,
            searching: true,
            paging: true,
            "columns": [
                { 
                    data: null,
                    render: function(data, type, row) {
                        var firstname = data.fname;
                        var middleInitial = data.mname ? data.mname.substr(0, 1) + '.' : '';
                        // Only display ext if it's not null, not 'N/A', and not empty
                        var ext = (data.ext && data.ext !== 'N/A') ? ' ' + data.ext : '';
                        var lastNameWithExt = data.lname + ext;
                        return firstname + ' ' + middleInitial + ' ' + lastNameWithExt;
                    }
                },
                {
                    data: 'date',
                    render: function(data, type, row) {
                        if (type === 'display' && data) {
                            var dateObj = new Date(data);
                            var options = { year: 'numeric', month: 'long', day: '2-digit' };
                            return dateObj.toLocaleDateString('en-US', options);
                        }
                        return data;
                    }
                },
                {
                    data: 'time',
                    render: function(data, type, row) {
                        if (type === 'display' && data) {
                            return moment(data, 'HH:mm').format('hh:mm A');
                        }
                        return data;
                    }
                },
                {data: 'preferfrom'},
                {data: 'preferto'},
                {
                    data: 'id',
                    render: function(data, type, row) {
                        if (type === 'display') {

                            var buttons = `
                                <button type="button"
                                    class="btn btn-sm btn-success btn-walkineditreferral mr-1 text-light"
                                    data-id="${row.id}"
                                    title="View Forms">
                                    <i class="fas fa-eye"></i>
                                </button>

                                <button type="button"
                                    class="btn btn-sm btn-danger btn-deletereferral mr-1"
                                    value="${data}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            `;

                            return buttons;
                        }

                        return data;
                    }
                }
            ],
            "createdRow": function (row, data, index) {
                $(row).attr('id', 'tr-' + data.id); 
            }
        });
        $(document).on('referralAdded', function() {
            dataTable.ajax.reload();
        });
    });

    // ------------------------------------
    // VIEW / EDIT / DELETE (consultations and referrals)
    // ------------------------------------
    $(document).ready(function() {
        const csrfHeaders = { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') };

        // Read the record from the table's data, so free text with quotes reaches the form intact
        function findRow(tableSelector, id) {
            return $(tableSelector).DataTable().rows().data().toArray()
                .find(row => String(row.id) === String(id));
        }

        function csvToArray(value) {
            return String(value ?? '').split(',').map(item => item.trim()).filter(Boolean);
        }

        function showAjaxError(xhr) {
            toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'An error occurred');
        }

        function submitEditForm($form, url, modalSelector, reloadEvent) {
            $.ajax({
                url: url,
                type: "POST",
                data: $form.serialize(),
                headers: csrfHeaders,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $(modalSelector).modal('hide');
                        $(document).trigger(reloadEvent);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: showAjaxError
            });
        }

        function confirmDelete(id, type, url, tableSelector) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to recover this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: type,
                        url: url.replace(':id', id),
                        headers: csrfHeaders,
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                $(tableSelector).DataTable().ajax.reload(null, false);
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: showAjaxError
                    });
                }
            });
        }

        function addMedicineRow(selectedMedId = '', selectedQty = '') {
            var $row = $($('#medicine-row-templateedit').html());
            var $medSelect = $row.find('select[name="medicine[]"]');
            var $qtyInput = $row.find('input[name="qty[]"]');

            if (selectedMedId) {
                var medId = String(selectedMedId).trim();
                var $option = $medSelect.find('option').filter(function() { return this.value === medId; });

                // Medicine no longer listed (deactivated or out of stock): add it so it still displays
                if ($option.length === 0) {
                    $option = $('<option>', { value: medId, text: 'Medicine #' + medId + ' (Unavailable)', disabled: true });
                    $medSelect.append($option);
                }
                $medSelect.val(medId);

                // Keep an unavailable dispensed medicine but lock the row so it cannot be edited or removed
                if ($option.prop('disabled')) {
                    $medSelect.prop('disabled', true);
                    $qtyInput.prop('readonly', true).addClass('bg-light');
                    // Disabled selects are not submitted, so send the medicine through a hidden input
                    $row.append($('<input>', { type: 'hidden', name: 'medicine[]', value: medId }));
                    $row.addClass('locked-row');
                }
            }
            if (selectedQty) {
                $qtyInput.val(String(selectedQty).trim());
            }

            $('#dynamic-fieldsedit').append($row);

            var $select = $('#dynamic-fieldsedit .medicine-row').last().find('select[name="medicine[]"]');
            if ($.fn.select2 && !$select.data('select2')) {
                $select.select2({ dropdownParent: $('#editcentermodalwalkinconsult'), width: '100%' });
            }
        }

        // Consultation: open modal
        $(document).on('click', '.btn-walkineditconsult', function() {
            var row = findRow('#consultationEmpTable', $(this).data('id'));
            if (!row) {
                return;
            }

            $('#editWalkinConsultId').val(row.id);
            $('#editWalkinConsultCode').val(row.consultID);
            $('#editWalkinConsultDate').val(row.date);
            $('#editWalkinConsultTime').val(row.time);
            $('#editWalkinConsultType').val(row.typeofconsultation ?? '');
            $('#editWalkinConsultChiefComplaint').val(csvToArray(row.chief_complaint)).trigger('change');
            $('#editWalkinConsultMedServ').val(csvToArray(row.medservrendered)).trigger('change');
            $('#editWalkinConsultBP').val(row.bp);
            $('#editWalkinConsultPR').val(row.pr);
            $('#editWalkinConsultRR').val(row.rr);
            $('#editWalkinConsultSPO2').val(row.spo);
            $('#editWalkinConsultBTemp').val(row.btemp);
            $('#editWalkinConsultLMP').val(row.lmp);
            $('#editWalkinConsultPHeight').val(row.pheight);
            $('#editWalkinConsultPWeight').val(row.pweight);
            $('#editWalkinConsultTreatment').val(row.treatment);
            $('#editWalkinConsultCertificate1').prop('checked', String(row.certificate) === '1');
            $('#editWalkinConsultCertificate2').prop('checked', String(row.certificate) === '0');

            var medicines = csvToArray(row.medicine);
            var qtys = csvToArray(row.qty);

            $('#dynamic-fieldsedit').empty();
            if (medicines.length > 0) {
                medicines.forEach((medId, i) => addMedicineRow(medId, qtys[i] || ''));
            } else {
                addMedicineRow('', '');
            }

            $('#editcentermodalwalkinconsult').modal('show');
        });

        $(document).on('click', '#editAddMedicine', function() {
            addMedicineRow('', '');
        });

        $(document).on('click', '#editRemoveMedicine', function() {
            var $rows = $('#dynamic-fieldsedit .medicine-row');
            var $editableRows = $rows.not('.locked-row');

            // Locked (unavailable) rows are never removed
            if ($editableRows.length === 0) {
                toastr.info('Out-of-stock medicines already dispensed cannot be removed.');
                return;
            }

            if ($rows.length > 1) {
                var $last = $editableRows.last();
                var $select = $last.find('select');
                if ($select.data('select2')) {
                    $select.select2('destroy');
                }
                $last.remove();
            } else {
                $editableRows.find('select').val('').trigger('change');
                $editableRows.find('input').val('');
            }
        });

        $('#editPVisit').submit(function(event) {
            event.preventDefault();
            submitEditForm($(this), walkinconsultUpdateRoute, '#editcentermodalwalkinconsult', 'pvisitAdded');
        });

        $(document).on('click', '.btn-deletewalkin', function() {
            confirmDelete($(this).val(), 'GET', walkinconsultDeleteRoute, '#consultationEmpTable');
        });

        // Referral: open modal
        $(document).on('click', '.btn-walkineditreferral', function() {
            var row = findRow('#referlistEmptab', $(this).data('id'));
            if (!row) {
                return;
            }

            $('#editWalkinReferralId').val(row.id);
            $('#editWalkinReferralCode').val(row.referralID);
            $('#editWalkinReferralDate').val(row.date);
            $('#editWalkinReferralTime').val(row.time);
            $('#editWalkinReferralBP').val(row.bp);
            $('#editWalkinReferralPR').val(row.pr);
            $('#editWalkinReferralRR').val(row.rr);
            $('#editWalkinReferralSPO2').val(row.spo);
            $('#editWalkinReferralBodyTemp').val(row.btemp);
            $('#editWalkinReferralLMP').val(row.lmp);
            $('#editWalkinReferralHeight').val(row.pheight);
            $('#editWalkinReferralWeight').val(row.pweight);
            $('#editWalkinReferralFrom').val(row.preferfrom);
            $('#editWalkinReferralTo').val(row.preferto);
            $('#editWalkinReferralReason').val(row.reasonrefer);
            $('#editWalkinReferralTentativeDiagnosis').val(row.tentdiagnose);
            $('#editWalkinReferralTreatment').val(row.treatmentmedgiven);

            $('#editcentermodalwalkinreferral').modal('show');
        });

        $('#editPReferral').submit(function(event) {
            event.preventDefault();
            submitEditForm($(this), walkinreferralUpdateRoute, '#editcentermodalwalkinreferral', 'referralAdded');
        });

        $(document).on('click', '.btn-deletereferral', function() {
            confirmDelete($(this).val(), 'POST', walkinreferralDeleteRoute, '#referlistEmptab');
        });
    });

</script>