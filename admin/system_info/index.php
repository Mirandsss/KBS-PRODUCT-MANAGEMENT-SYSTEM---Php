<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Information</title>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f6f9;
        }
        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: auto;
            max-width: 800px;
        }
        .card-header {
            background-color: #007bff;
            color: white;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-header h5 {
            margin: 0;
            font-size: 1.25rem;
        }
        .card-body {
            padding: 1.5rem;
        }
        .card-footer {
            background-color: #f8f9fa;
            padding: 1rem 1.5rem;
            border-top: 1px solid #e9ecef;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .control-label {
            display: block;
            margin-bottom: .5rem;
            font-weight: bold;
        }
        .form-control {
            width: 100%;
            padding: .5rem;
            border: 1px solid #ced4da;
            border-radius: .25rem;
        }
        .custom-file {
            position: relative;
            display: block;
            width: 100%;
            height: calc(1.5em + .75rem + 2px);
            margin-bottom: 0;
        }
        .custom-file-input {
            position: relative;
            z-index: 2;
            width: 100%;
            height: calc(1.5em + .75rem + 2px);
            margin: 0;
            opacity: 0;
        }
        .custom-file-label {
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            z-index: 1;
            height: calc(1.5em + .75rem + 2px);
            padding: .375rem .75rem;
            font-weight: 400;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            border: 1px solid #ced4da;
            border-radius: .25rem;
            transition: background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
            cursor: pointer;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
            border: none;
            padding: .5rem 1rem;
            border-radius: .25rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        img#cimg, img#cimg2 {
            height: 15vh;
            width: 15vh;
            object-fit: scale-down;
            border-radius: 100% 100%;
        }
        img#cimg2 {
            height: 50vh;
            width: 100%;
            object-fit: contain;
            border-radius: 0;
        }
        .d-flex.justify-content-center {
            display: flex;
            justify-content: center;
        }

        /* Custom Modal */
        #custom-modal {
            display: none; /* Initially hidden */
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            max-width: 400px;
            text-align: center;
        }
        .modal-content button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div id="custom-modal">
  <div class="modal-content">
    <p id="modal-text"></p>
    <button id="modal-close">OK</button>
  </div>
</div>

<div class="col-lg-12">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h5 class="card-title">System Information</h5>
        </div>
        <div class="card-body">
            <form action="" id="system-frm">
                <div id="msg" class="form-group"></div>
                <div class="form-group">
                    <label for="name" class="control-label">System Name</label>
                    <input type="text" class="form-control form-control-sm" name="name" id="name" value="Sample System">
                </div>
                <div class="form-group">
                    <label for="short_name" class="control-label">System Short Name</label>
                    <input type="text" class="form-control form-control-sm" name="short_name" id="short_name" value="Sample">
                </div>
                <div class="form-group">
                    <label for="logo_file" class="control-label">System Logo</label>
                    <div class="custom-file">
                      <input type="file" class="custom-file-input rounded-circle" id="logo_file" name="img" onchange="displayImage(this, 'cimg')">
                      <label class="custom-file-label" for="logo_file">Choose file</label>
                    </div>
                </div>
                <div class="form-group d-flex justify-content-center">
                    <img src="https://placehold.co/150x150/e9ecef/212529?text=Logo" alt="System Logo" id="cimg" class="img-fluid img-thumbnail">
                </div>
                <div class="form-group">
                    <label for="cover_file" class="control-label">Cover</label>
                    <div class="custom-file">
                      <input type="file" class="custom-file-input" id="cover_file" name="cover" onchange="displayImage(this, 'cimg2')">
                      <label class="custom-file-label" for="cover_file">Choose file</label>
                    </div>
                </div>
                <div class="form-group d-flex justify-content-center">
                    <img src="https://placehold.co/800x400/e9ecef/212529?text=Cover+Photo" alt="Cover Photo" id="cimg2" class="img-fluid img-thumbnail">
                </div>
            </form>
        </div>
        <div class="card-footer">
            <div class="col-md-12">
                <div class="row">
                    <button class="btn btn-sm btn-primary" form="system-frm">Update</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    // Show a custom modal message
    function showModal(message, type = 'success') {
        const modal = $('#custom-modal');
        $('#modal-text').text(message);
        modal.css('display', 'flex');

        $('#modal-close').on('click', function() {
            modal.hide();
        });
    }

    // New, unified function to display image previews
    function displayImage(input, imgId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#' + imgId).attr('src', e.target.result);
                $(input).siblings('.custom-file-label').html(input.files[0].name);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    $(document).ready(function(){
        // Dummy function to simulate a PHP alert_toast
        <?php if(false): ?>
            // The original PHP code is here, but it can't be executed in this environment.
            // I'm replacing it with a JavaScript equivalent.
            alert_toast("<?php echo $_settings->flashdata('success') ?>", 'success');
        <?php endif; ?>

        // Simulate a success message after form submission for testing
        $('#system-frm').on('submit', function(e) {
            e.preventDefault();
            // In a real application, you would submit the form via AJAX here.
            // For this example, we'll just show a success message.
            showModal('System Information has been successfully updated!', 'success');
        });
    });
</script>
