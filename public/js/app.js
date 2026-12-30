$.ajaxSetup({
  headers: {
    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
  },
})

$(document).ready(function () {
  $(".loading-option").hide()

  $(".form-block .btn-submit").click(function (e) {
    const loading = ($(this).data("loading")) ? $(this).data("loading") : "LOADING..."
      $(this).addClass("btn-loader").html(`<span class="spinner-border spinner-border-sm" style="margin-right: 10px;" role="status" aria-hidden="true"></span>${loading}`).attr("disabled", true)
    $(this).closest(".form-block").submit()
  })

  $(".set-tooltip").tooltip({
    container: 'body'
  })

  $(".dropdown").on("show.bs.dropdown", function() {
    $(this).find(".set-tooltip").tooltip("hide")
  })

  // Tombol mata pada <x-form.input-password>
  $(document).on("click", ".btn-toggle-password", function() {
    const input = $(this).closest(".input-group-password").find("input")
    const icon = $(this).find("i")
    const show = input.attr("type") === "password"

    input.attr("type", show ? "text" : "password")
    icon.toggleClass("ti-eye", !show).toggleClass("ti-eye-off", show)
    $(this).attr("title", show ? $(this).data("label-hide") : $(this).data("label-show"))
  })
})

function setCounter() {
  $(".counter-number").countTo({
    onComplete: function (value) {
      $(this).html($(this).data("number"))
    }
  })
}

function setNotifSuccess(message, redirect)
{
  Swal.fire({
    icon: "success",
    title: label_success,
    text: message,
  }).then((result) => {
    if (result.isConfirmed) {
      if (redirect === undefined || redirect === false)
        Swal.close()
      else if (redirect == "reload")
        location.reload()
      else
        window.location = redirect
    } else {
      Swal.close()
    }
  })
}

function setNotifFail(message)
{
  Swal.fire(label_failed, message, "error")
}

function setNotifInfo(message, redirect) {
  Swal.fire({
    icon: "info",
    title: label_info,
    text: message,
  }).then((result) => {
    if (result.isConfirmed) {
      if (redirect === undefined || redirect === false)
        Swal.close()
      else if (redirect == "reload")
        location.reload()
      else
        window.location = redirect
    } else {
      Swal.close()
    }
  })
}

function ajaxError(status) {
  Swal.fire(label_failed, "Maaf telah terjadi kesalahan, harap laporkan error ini", "error")
}

function ajaxLaravelError(xhr) {
  if (xhr.status == 422) {
    for (index in xhr.responseJSON.errors)

      setNotifInfo(xhr.responseJSON.errors[index][0])
  } else
    ajaxError(xhr.status)
}

function deleteConfirm(url, redirect, grid, text) {
  Swal.fire({
    icon: "warning",
    title: label_confirmation,
    text: text ?? string_confirm_delete,
    showCancelButton: true,
    confirmButtonText: label_yes,
    cancelButtonText: label_cancel,
    showLoaderOnConfirm: true,
    preConfirm: () => {
      $.ajax({
        type: "DELETE",
        url: url,
        dataType: "json",
        success: function (response) {
          if (response.status) {
            if (grid != undefined) {
              window.LaravelDataTables[grid].ajax.reload()
            }

            setNotifSuccess(response.message, redirect)
          } else
            setNotifInfo(response.message)
        },
        error: function (xhr, ajaxOptions, thrownError) {
          ajaxError(xhr.status)
        }
      })

      return true
    }
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.close()
    }
  })
}

function htmlEntities(str) {
  return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function phoneFormat(phone) {
  const len = phone.length
  const phone1 = phone.substring(0, 4);
  const phone2 = phone.substring(4, 8);
  const phone3 = phone.substring(8, 12);
  const phone4 = (len > 12) ? '-' + phone.substring(12, len) : '';

  return phone1 + '-' + phone2 + '-' + phone3 + phone4;
}

function moneyFormat(a) {
  return a.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
}

function monthFormat(month, format) {
  var format = (format == undefined) ? "mmmm" : format

  if (format == 'mmmm') {
    var fm = month_mmmm;
  } else if (format == 'mmm') {
    var fm = month_mmm;
  } else if (format == 'romawi') {
    var fm = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
  }

  return fm[month];
}

function dayFormat(day, format) {
  var index = day - 1
  var format = (format == undefined) ? "dddd" : format

  if (format == 'dddd') {
    var fd = day_dddd;
  } else if (format == 'ddd') {
    var fd = day_ddd;
  }

  return fd[index];
}

function dateFormat(date, format) {
  var format = (format == undefined) ? "{dd} {mmmm} {yyyy}" : format
  var date = new Date(date)
  var dd = date.getDate()
  var dddd = dayFormat(date.getDay())
  var mmmm = monthFormat(date.getMonth())
  var mmm = monthFormat(date.getMonth(), "mmm")
  var mm = date.getMonth() + 1
  var yyyy = date.getFullYear()
  var yyy = yyyy.toString().substring(2, 4)
  var hh = date.getHours()
  var ii = date.getMinutes()

  dd = (dd < 10) ? "0" + dd : dd
  mm = (mm < 10) ? "0" + mm : mm
  hh = (hh < 10) ? "0" + hh : hh
  ii = (ii < 10) ? "0" + ii : ii

  var result = format.replace("{dd}", dd)
    .replace("{dddd}", dddd)
    .replace("{mmmm}", mmmm)
    .replace("{mmm}", mmm)
    .replace("{mm}", mm)
    .replace("{yyyy}", yyyy)
    .replace("{yyy}", yyy)
    .replace("{hh}", hh)
    .replace("{ii}", ii)

  return result
}

function setSelect2(allowClear) {
  var allowClear = (allowClear == undefined) ? false : allowClear

  $(".select2").select2({
    placeholder: label_choose,
    allowClear: allowClear,
    width: "100%"
  })

  $(document).off("select2:open.setSelect2").on("select2:open.setSelect2", () => {
    document.querySelector(".select2-container--open .select2-search__field")?.focus()
  })
}

function setMoney(a) {
    return a.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function setDatePicker() {
    $(".datepicker").daterangepicker({
        singleDatePicker: true,
        showDropdowns: true,
        autoUpdateInput: false,
        locale: {
            format: 'DD-MM-YYYY'
        }
    }).on('apply.daterangepicker', function (ev, picker) {
        $(this).val(picker.startDate.format('DD-MM-YYYY'));
    })
}

function setDateRangePicker(input1, input2) {
    $(".daterangespicker").daterangepicker({
        showDropdowns: true,
        autoUpdateInput: false,
        locale: {
            format: 'DD-MM-YYYY'
        }
    }).on('apply.daterangepicker', function (ev, picker) {
        const start = picker.startDate.format('DD-MM-YYYY')
        const end = picker.endDate.format('DD-MM-YYYY')

        $(this).val(`${dateFormat(picker.startDate, "{dd} {mmm} {yyyy}")} - ${dateFormat(picker.endDate, "{dd} {mmm} {yyyy}")}`)
        $(input1).val(start);
        $(input2).val(end);
    })
}

function setDateTimeRangePicker(input1, input2) {
    $(".daterangespicker").daterangepicker({
        showDropdowns: true,
        autoUpdateInput: false,
        locale: {
            format: 'DD-MM-YYYY HH:MM'
        }
    }).on('apply.daterangepicker', function (ev, picker) {
        const start = picker.startDate.format('DD-MM-YYYY HH:MM')
        const end = picker.endDate.format('DD-MM-YYYY HH:MM')

        $(this).val(`${dateFormat(picker.startDate, "{dd} {mmm} {yyyy}, {hh}:{mm} WIB")} - ${dateFormat(picker.endDate, "{dd} {mmm} {yyyy}, {hh}:{mm} WIB")}`)
        $(input1).val(start);
        $(input2).val(end);
    })
}

function setYearPicker() {
    $(".yearpicker").daterangepicker({
        singleDatePicker: true,
        showDropdowns: false,
        autoUpdateInput: false,
        locale: {
            format: 'YYYY'
        }
    }).on('apply.daterangepicker', function (ev, picker) {
        $(this).val(picker.startDate.format('YYYY'));
    })
}

function setTimePicker() {
    $(".timepicker").clockpicker({
        autoclose: true
    })
}

function setTextEditor(id, tools, extra) {
    if (tools == undefined) {
        tools = [
            // Full Version
            // { name: 'document', items: [ 'Source', '-', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates' ] },
            // { name: 'clipboard', items: [ 'Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo' ] },
            // { name: 'editing', items: [ 'Find', 'Replace', '-', 'SelectAll', '-', 'Scayt' ] },
            // { name: 'forms', items: [ 'Form', 'Checkbox', 'Radio', 'TextField', 'Textarea', 'Select', 'Button', 'ImageButton', 'HiddenField' ] },
            // '/',
            // { name: 'basicstyles', items: [ 'Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'CopyFormatting', 'RemoveFormat' ] },
            // { name: 'paragraph', items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl', 'Language' ] },
            // { name: 'links', items: [ 'Link', 'Unlink', 'Anchor' ] },
            // { name: 'insert', items: [ 'Image', 'Flash', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe' ] },
            // '/',
            // { name: 'styles', items: [ 'Styles', 'Format', 'Font', 'FontSize' ] },
            // { name: 'colors', items: [ 'TextColor', 'BGColor' ] },
            // { name: 'tools', items: [ 'Maximize', 'ShowBlocks' ] },
            // { name: 'about', items: [ 'About' ] }

            // Custom
            { name: 'document', items: ['Source', '-', 'Preview', 'Print', '-', 'Templates'] },
            { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
            { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt'] },
            { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
            { name: 'colors', items: ['TextColor', 'BGColor'] },
            { name: 'tools', items: ['Maximize', 'ShowBlocks'] },
            { name: 'about', items: ['About'] },
            '/',
            { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'CopyFormatting', 'RemoveFormat'] },
            { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl', 'Language'] },
            { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
            { name: 'insert', items: ['HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak'] },
        ]
    }

    if (extra == undefined)
        extra = 'justify'

    var id = (id == undefined) ? 'text-editor' : id
    CKEDITOR.replace(id, {
        toolbar: tools,
        removeButtons: 'Format',
        extraPlugins: extra,
        contentsCss: ["body {font-size: 16px;font-family: Roboto, sans-serif;}"]
    });
}

function censorText(str, censorChar = '*') {
    if (str.length <= 2) {
        return str;
    }

    const middleStart = Math.floor(str.length / 4);
    const middleEnd = Math.ceil(str.length * 2 / 3);
    const middleLength = middleEnd - middleStart;

    const censoredMiddle = censorChar.repeat(middleLength);

    return str.substring(0, middleStart) + censoredMiddle + str.substring(middleEnd);
}

function deleteConfirmPassword(url, redirect, grid){
    Swal.fire({
        title: "KONFIRMASI",
        text: "Apakah Anda yakin ingin menghapus data ini?\nHarap masukan password akun login Anda untuk verifikasi",
        icon: "warning",
        input: "password",
        showCancelButton: true,
        confirmButtonColor: '#e65251',
        confirmButtonText: "YA",
        cancelButtonText: "BATAL",
        showLoaderOnConfirm: true,
    }).then((result) => {

        if (result.isConfirmed) {

            var formdata = {
                passwordauth: result.value,
            }

            $.ajax({
                type: "DELETE",
                url: url,
                data: formdata,
                dataType: "json",
                success: function (response) {

                    if (grid != undefined) {
                        window.LaravelDataTables[grid].ajax.reload()
                    }

                    setNotifSuccess(response.message, redirect)
                },
                error: function (xhr, ajaxOptions, thrownError) {

                    if (xhr.status == 422) {
                        for(index in xhr.responseJSON.errors)
                        Swal.fire("FAILED", xhr.responseJSON.errors[index][0], "error")
                    } else {
                        ajaxError(xhr.status)
                    }

                }
            })
        }

    })
}
