@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 700px;">
  <div class="card-body">
    <h3 class="text-center bg-success p-3 mb-3">Submit Your Application</h3>

    <div id="app-alert" class="alert d-none"></div>

    <form id="applicationForm" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label>Contact Email</label>
        <input type="email" name="contact_email" class="form-control" required>
      </div>

      <div class="mb-3">
       <label class="d-block">Contact Phone</label>
       <input id="contact_phone" type="tel" name="contact_phone" class="form-control" placeholder="Enter your phone number" required>
      </div>



      <div class="mb-3">
        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Gender</label>
        <select name="gender" class="form-select" required>
          <option value="">Select gender</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Country</label>
        <input type="text" name="country" class="form-control" required>
      </div>

      <div class="mb-3">
       <label for="fileInput" class="form-label">Files (Images or PDFs)</label>
       <input class="form-control" name="files[]" type="file" id="fileInput" multiple>
       <ul class="list-group mt-2" id="fileList"></ul>
       <div class="form-text">You can upload multiple files.</div>
      </div>


      <div class="mb-3">
        <label>Comments (optional)</label>
        <textarea name="comments" class="form-control" rows="3"></textarea>
      </div>

      <button type="submit" class="btn btn-primary w-100">Submit Application</button>
    </form>
  </div>
</div>
@endsection



@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<script>

const phoneInputField = document.querySelector("#contact_phone");
const iti = window.intlTelInput(phoneInputField, {
  initialCountry: "eg",
  preferredCountries: ["eg", "sa", "us"],
  separateDialCode: true,
  utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js",
});



const form = document.getElementById('applicationForm');
const alertBox = document.getElementById('app-alert');
const fileInput = document.getElementById('fileInput');
const fileList = document.getElementById('fileList');
let selectedFiles = [];


fileInput.addEventListener('change', (e) => {
    for (let i = 0; i < e.target.files.length; i++) {
        selectedFiles.push(e.target.files[i]);
    }
    renderFileList();
});


function renderFileList() {
    fileList.innerHTML = '';

    selectedFiles.forEach((file, index) => {
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between align-items-center';
        li.textContent = file.name;

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'btn btn-sm btn-danger ms-2';
        removeBtn.textContent = 'Remove';
        removeBtn.addEventListener('click', () => {
            selectedFiles.splice(index, 1);
            renderFileList();
        });

        li.appendChild(removeBtn);
        fileList.appendChild(li);
    });
}

form.addEventListener('submit', async (e) => {
    e.preventDefault();

 if (!iti.isValidNumber()) {
        alertBox.className = 'alert alert-danger';
        alertBox.textContent = 'Please enter a valid phone number.';
        alertBox.classList.remove('d-none');
        return;
    }

    const formData = new FormData(form);
    formData.set('contact_phone', iti.getNumber());
    selectedFiles.forEach(file => formData.append('files[]', file));

    try {
        const response = await fetch("{{ route('application.store') }}", {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: formData
        });

        const data = await response.json();

        if (response.ok) {
            alertBox.className = 'alert alert-success';
            alertBox.textContent = data.message;
            alertBox.classList.remove('d-none');
            form.reset();
            selectedFiles = [];
            renderFileList();
        } else {
            let message = '';
            if (data.errors) {
                for (let key in data.errors) {
                    message += data.errors[key][0] + '\n';
                }
            } else {
                message = data.message || 'Something went wrong.';
            }
            alertBox.className = 'alert alert-danger';
            alertBox.textContent = message;
            alertBox.classList.remove('d-none');
        }
    } catch (error) {
        console.error(error);
        alertBox.className = 'alert alert-danger';
        alertBox.textContent = 'An error occurred while submitting the application.';
        alertBox.classList.remove('d-none');
    }
});




</script>

@endsection


