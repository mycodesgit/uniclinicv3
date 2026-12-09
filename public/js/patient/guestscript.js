    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right"
    };
    // Age in whole years from a Y-m-d birthdate; null when there is no valid date.
    // Display only: age is never stored, it is worked out from birthdate each time.
    function calculateAge(birthdate) {
        if (!birthdate) {
            return null;
        }
        var parts = String(birthdate).substring(0, 10).split('-');
        if (parts.length !== 3) {
            return null;
        }
        var birth = new Date(+parts[0], +parts[1] - 1, +parts[2]);
        if (isNaN(birth.getTime())) {
            return null;
        }
        var today = new Date();
        var age = today.getFullYear() - birth.getFullYear();
        var m = today.getMonth() - birth.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) {
            age--;
        }
        return age >= 0 ? age : null;
    }

    function updateAgeField(input) {
        var age = calculateAge($(input).val());
        $($(input).data('age-target')).val(age === null ? '' : age);
    }

    $(document).on('input.page change.page', '.js-guest-birthdate', function() {
        updateAgeField(this);
    });

    $(document).ready(function() {
        $('#guestpatientform').submit(function(event) {
            event.preventDefault();
            var formData = $(this).serialize();

            $.ajax({
                url: AppRoutes.patientsCreate,
                type: "POST",
                data: formData,
                success: function(response) {
                    if(response.success) {
                        toastr.success(response.message);
                        console.log(response);
                        $(document).trigger('guestAdded');
                        $('#guestpatientform')[0].reset();
                        $('#guestAge').val('');
                        $('#centermodalAddNewGuestPatient').modal('hide');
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

        var dataTable = $('#guesttabletab').DataTable({
            "ajax": {
                "url": AppRoutes.patientsShowguest,
                "type": "GET",
            },
            "bFilter": true,
			//"sDom": 'fBtlpi',
			"ordering": true,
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
			"scrollX": false,         // Enable horizontal scrolling
			"scrollCollapse": true,  // Adjust table size when the scroll is used
			"responsive": false,
			"autoWidth": false,
            "info": true,
            // destroy: true,
            // info: true,
            // responsive: true,
            // lengthChange: true,
            // searching: true,
            // paging: true,
            "columns": [
                {data: 'patientID'},
                {
                    data: null,
                    render: function(data, type, row) {
                        var firstname = data.fname;
                        var middleInitial = data.mname ? data.mname.substr(0, 1) + '.' : '';
                        var ext = (data.ext && data.ext !== 'N/A') ? ' ' + data.ext : '';
                        var lastNameWithExt = data.lname + ext;
                        return firstname + ' ' + middleInitial + ' ' + lastNameWithExt;
                    }
                },
                {data: 'gender'},
                {
                    data: 'birthdate',
                    render: function(data, type) {
                        var age = calculateAge(data);
                        if (type === 'sort' || type === 'type') {
                            return age === null ? -1 : age;
                        }
                        return age === null ? 'N/A' : age;
                    }
                },
                {data: 'civil_status'},
                {data: 'patient_type', defaultContent: ''},
                {data: 'address'},
                {
                    data: 'id',
                    render: function(data, type, row) {
                        if (type === 'display') {
                            var dropdown = '<div class="btn-group" role="group">' +
                                '<button type="button" class="btn btn-success btn-sm dropdown-toggle text-light" data-bs-toggle="dropdown" aria-expanded="false"></button>' +
                                '<ul class="dropdown-menu">' +
                                '<a href="#" class="dropdown-item btn-guestedit">' +
                                '<i class="fas fa-pen"></i> Edit' +
                                '</a>' +
                                '<button type="button" value="' + data + '" class="dropdown-item med-delete">' +
                                '<i class="fas fa-trash"></i> Delete' +
                                '</button>' +
                                '</ul>' +
                                '</div>';
                            return dropdown;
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
        $(document).on('guestAdded.page', function() {
            dataTable.ajax.reload(null, false);
        });

        $(document).on('click.page', '.btn-guestedit', function(e) {
            e.preventDefault();
            var guest = dataTable.row($(this).closest('tr')).data();

            $('#editGuestId').val(guest.id);
            $('#editGuestLname').val(guest.lname);
            $('#editGuestFname').val(guest.fname);
            $('#editGuestMname').val(guest.mname);
            $('#editGuestExt').val(guest.ext || '');
            // <input type="date"> needs Y-m-d; drop any time part
            $('#editGuestBirthdate').val(guest.birthdate ? String(guest.birthdate).substring(0, 10) : '');
            updateAgeField($('#editGuestBirthdate')[0]);
            $('#editGuestGender').val(guest.gender);
            $('#editGuestCivilStatus').val(guest.civil_status);
            $('#editGuestPatientType').val(guest.patient_type);
            $('#editGuestAddress').val(guest.address);

            $('#editGuestPatientModal').modal('show');
        });

        $('#editGuestPatientForm').submit(function(event) {
            event.preventDefault();

            $.ajax({
                url: AppRoutes.patientsGuestUpdate,
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    toastr.success(response.message);
                    $('#editGuestPatientModal').modal('hide');
                    $(document).trigger('guestAdded');
                },
                error: function(xhr) {
                    var message = xhr.responseJSON && xhr.responseJSON.message;
                    toastr.error(message || 'An error occurred');
                }
            });
        });
    });

var provincesRoute = AppRoutes.getPortalProvinces;
var citiesRoute = AppRoutes.getPortalCities;
var barangaysRoute = AppRoutes.getPortalBarangays;

function updateAddress() {
    let hnum = $('#viewdatastudHnum').val(); // house number input
    let barangay = $('#barangay').find(':selected').data('name');
    let city = $('#city').find(':selected').data('name');
    let province = $('#province').find(':selected').data('name');
    let region = $('#region').find(':selected').data('name');
    let zipcode = $('#zipcode').val(); // hidden or text input for zip

    // Filter out undefined or empty values, then join with comma
    let fullAddress = [hnum, barangay, city, province, region, zipcode].filter(Boolean).join(', ');

    $('#viewdatastudAddress').val(fullAddress).trigger('change');
    $('#viewdatastudHnum').on('input', updateAddress);
}


$(document).ready(function () {
    $('#viewdatastudHnum').on('input', updateAddress);
});

$(document).ready(function () {
    $('#region').on('change', function () {
        var regionId = $(this).val();
        var regionName = $(this).find(':selected').data('name');
        $('#region_name').val(regionName).trigger('change');
        updateAddress(); // Update address

        $('#province').empty().append('<option disabled selected>Loading...</option>');
        $.get(provincesRoute + '/' + regionId, function (data) {
            $('#province').html('<option disabled selected>Select Province</option>');
            data.forEach(p => $('#province').append(`<option value="${p.province_id}" data-name="${p.name}">${p.name}</option>`));
        });
    });

    $('#province').on('change', function () {
        var provinceId = $(this).val();
        var provinceName = $(this).find(':selected').data('name');
        $('#province_name').val(provinceName).trigger('change');
        updateAddress(); // Update address

        $('#city').empty().append('<option disabled selected>Loading...</option>');
        $.get(citiesRoute + '/' + provinceId, function (data) {
            $('#city').html('<option disabled selected>Select City</option>');
            data.forEach(c => $('#city').append(`<option value="${c.city_id}" data-name="${c.name}" data-zip="${c.zip_code}">${c.name}</option>`));
        });
    });

    $('#city').on('change', function () {
        var cityName = $(this).find(':selected').data('name');
        var zip = $(this).find(':selected').data('zip') || '';

        $('#city_name').val(cityName).trigger('change');
        $('#zipcode').val(zip).trigger('change');
        updateAddress(); // Update address

        var cityId = $(this).val();
        $('#barangay').empty().append('<option disabled selected>Loading...</option>');
        $.get(barangaysRoute + '/' + cityId, function (data) {
            $('#barangay').html('<option disabled selected>Select Barangay</option>');
            data.forEach(b => $('#barangay').append(`<option value="${b.id}" data-name="${b.name}" style="text-transform: uppercase;">${b.name}</option>`));
        });
    });

    $('#barangay').on('change', function () {
        var brgyName = $(this).find(':selected').data('name');
        $('#brgy_name').val(brgyName).trigger('change');
        updateAddress(); // Update address
    });
});
