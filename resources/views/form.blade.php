@extends('layouts.admin')
<link rel="stylesheet" href="{{ asset('css/form-builder.css') }}">

@section('content')
<div class="content-wrapper">
    <div class="container-fluid">
        <div class="py-5">

            <div class="mb-5">
                <input type="text" id="formTitle" maxlength="200"
                    class="form-control form-control-md rounded-md from-name"
                    placeholder="Untitled Form">
                <div class="d-flex align-items-center justify-content-between ">
                    <div class="text-muted mt-1 small">
                        Submission URL: <a href="#">{{ $title }}</a>
                    </div>
                    <small class="text-muted">
                        <span id="titleCount">0</span>/200 characters
                    </small>


                </div>
            </div>

            <ul class="nav nav-pills mb-3 field-button gap-2">
                <li class="nav-item p-0">
                    <a class="nav-link active" href="#">Form Editor</a>
                </li>
                <li class="nav-item p-0">
                    <a class="nav-link" href="#">Settings</a>
                </li>
            </ul>

            <div class="from-editor-row d-flex align-items-start gap-sm-2 flex-column flex-md-row">
                <div class="from-left">
                    <div class="dropCanvas_wrap">
                        <div id="dropCanvas" class="border border-dashed p-4 bg-light custom-scroll drop-canvas">
                            <div id="emptyState" class="text-center  d-flex align-items-center justify-content-center empty-state">

                                <div>
                                    <div class="illo d-flex align-items-center justify-content-center ">
                                        <div class="illo-bg position-relative">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="3" y="3" width="13" height="13" rx="3" fill="#ccc" />
                                                <rect x="20" y="3" width="13" height="13" rx="3" fill="#ccc" />
                                                <rect x="3" y="20" width="13" height="13" rx="3" fill="#ccc" />
                                                <rect x="20" y="20" width="13" height="6" rx="3" fill="#ccc" />
                                                <rect x="20" y="29" width="6" height="4" rx="2" fill="#ddd" />
                                                <rect x="28" y="29" width="5" height="4" rx="2" fill="#ddd" />
                                            </svg>
                                            <div class="plus-badge"><i class="bi  bi-plus"></i></div>

                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <h4>Your form is empty</h4>
                                        <p class="text-muted">Add fields from the right panel to start<br /> building your form</p>
                                        <button class="empty-add-btn rounded-md px-3 py-2" onclick="switchPanel('add')">
                                            <i class="bi bi-plus"></i> Add your field
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="d-flex  justify-content-end justify-content-md-between my-4 gap-2">
                        <button class="btn btn-outline-secondary" id="cancelBtn">Cancel</button>
                        <button class="btn btn-primary" id="nextBtn">Next <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>

                <div class="from-right">
                    <div class="border rounded-md p-3 p-md-4 bg-white">
                        <div class="from-wrap">

                            <ul class="nav nav-pills mb-4 field-button gap-2">
                                <li class="nav-item p-0">
                                    <button id="addFieldsTab" class="nav-link active" type="button">Add Fields</button>
                                </li>
                                <li class="nav-item p-0">
                                    <button id="fieldOptionsTab" class="nav-link" type="button">Field Options</button>
                                </li>
                            </ul>


                            <div id="addFieldsPanel" class="row g-2 px-2">
                                <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-blue" draggable="true" data-type="text"><i class="bi bi-input-cursor-text"></i>Text Input</div>
                                </div>
                                 <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-blue" draggable="true" data-type="textarea"><i class="bi bi-text-paragraph"></i>Text Area</div>
                                </div>
                               <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-teal" draggable="true" data-type="number"><i class="bi bi-123"></i>Number Input</div>
                                </div>
                                <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-pink" draggable="true" data-type="email"><i class="bi bi-envelope"></i>Email Input</div>
                                </div>
                                 <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-blue" draggable="true" data-type="phone"><i class="bi bi-telephone"></i>Phone Input</div>
                                </div>
                               <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-purple" draggable="true" data-type="dropdown"><i class="bi bi-chevron-down"></i>Dropdown</div>
                                </div>
                               <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-purple" draggable="true" data-type="radio"><i class="bi bi-record-circle"></i>Radio Buttons</div>
                                </div>
                                <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-purple" draggable="true" data-type="checkbox"><i class="bi bi-check2-square"></i>Checkboxes</div>
                                </div>
                                 <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-amber" draggable="true" data-type="date"><i class="bi bi-calendar3"></i>Date Picker</div>
                                </div>
                              <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-amber" draggable="true" data-type="file"><i class="bi bi-cloud-upload"></i>File Upload</div>
                                </div>
                             <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-coral" draggable="true" data-type="title"><i class="bi bi-type-h1"></i>Title</div>
                                </div>
                          <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-coral" draggable="true" data-type="description"><i class="bi bi-card-text"></i>Description</div>
                                </div>
                             <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-gray" draggable="true" data-type="newline"><i class="bi bi-arrow-return-left"></i>New Line</div>
                                </div>
                         <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-gray" draggable="true" data-type="pagebreak"><i class="bi bi-file-break"></i>Page Break</div>
                                </div>
                             <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-gray" draggable="true" data-type="hidden"><i class="bi bi-eye-slash"></i>Hidden Field</div>
                                </div>
                             <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-pink" draggable="true" data-type="state"><i class="bi bi-geo-alt"></i>State</div>
                                </div>
                            <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-pink" draggable="true" data-type="city"><i class="bi bi-buildings"></i>City</div>
                                </div>
                            <div class="col-6 col-sm-4 col-md-6">
                                    <div class="field-tile c-pink" draggable="true" data-type="statecity"><i class="bi bi-map"></i>State &amp; City</div>
                                </div>
                            </div>
                            <div id="fieldOptionsPanel" class="d-none">

                                <label class="form-label">Label</label>
                                <input type="text" id="optionLabel" class="form-control mb-3">
                                <div id="wrap_placeholder">
                                    <label class="form-label">Placeholder</label>
                                    <input type="text" id="optionPlaceholder" class="form-control mb-3">
                                </div>
                                <label class="form-label">CSS Class</label>
                                <input type="text" id="optionClass" class="form-control mb-3">


                                <div class="form-check form-switch mb-0 ps-7">
                                    <input
                                        type="checkbox"
                                        id="optionRequired"
                                        class="form-check-input">

                                    <label class="form-check-label mb-0 ms-2" for="optionRequired">
                                        Required
                                    </label>
                                </div>
                                <div id="constraintsWrapper">
                                    <hr />
                                    <div class="mb-3 const-heading">
                                        <h6 class="fw-semibold text-uppercase">Constraints</h6>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <div id="wrap_minmax" class="d-none">
                                        <div class="d-flex gap-2">
                                            <div class="min_ch">
                                                <label class="form-label">Min Characters</label>
                                                <input type="number" id="optionMin" class="form-control mb-3">
                                            </div>
                                            <div class="min_ch">
                                                <label class="form-label">Max Characters</label>

                                                <input type="number" id="optionMax" class="form-control mb-3">
                                            </div>
                                        </div>
                                    </div>
                                    <div id="wrap_default" class="d-none">
                                        <label class="form-label">Default Value</label>
                                        <input type="text" id="optionDefault" class="form-control mb-3">
                                    </div>


                                    <div id="optionsWrapper" class="d-none mb-3">
                                        <label class="form-label">Options</label>

                                        <div id="optionsList"></div>
                                        <div class="text-start">
                                            <button type="button"
                                                class="theme-btn-outline mt-2"
                                                onclick="addOption()">
                                                + Add Option
                                            </button>
                                        </div>
                                    </div>

                                </div>
                                <button class="btn btn-danger w-100 fw-medium" onclick="deleteField(selectedFieldId)">
                                    <i class="bi bi-trash"></i> Remove Element
                                </button>
                            </div>



                        </div>
                    </div>
                </div>
            </div>



        </div>
    </div>
</div>
<div class="modal fade" id="jsonModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Form JSON Schema</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <pre id="jsonOutput"
                    style="max-height:500px;overflow:auto;background:#f8f9fa;padding:15px;border-radius:5px;">
                </pre>
            </div>

        </div>
    </div>
</div>
</div>

<script>
    let draggedFieldType = null;
    let formFields = [];
    let selectedFieldId = null;

    const fieldLabels = {
        text: 'Text Input',
        textarea: 'Text Area',
        number: 'Number Input',
        email: 'Email Input',
        phone: 'Phone Input',
        dropdown: 'Dropdown',
        radio: 'Radio Buttons',
        checkbox: 'Checkboxes',
        date: 'Date Picker',
        file: 'File Upload',
        title: 'Title',
        description: 'Description',
        newline: 'New Line',
        pagebreak: 'Page Break',
        hidden: 'Hidden Field',
        state: 'State',
        city: 'City',
        statecity: 'State & City',
    };

    document.getElementById('formTitle').addEventListener('input', function() {
        document.getElementById('titleCount').innerText = this.value.length;
    });

    document.querySelectorAll('.field-tile').forEach(tile => {
        tile.addEventListener('dragstart', function() {
            draggedFieldType = this.dataset.type;
        });
    });

    const dropCanvas = document.getElementById('dropCanvas');

    dropCanvas.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropCanvas.classList.add('drag-over');
    });

    dropCanvas.addEventListener('dragleave', function() {
        dropCanvas.classList.remove('drag-over');
    });

    dropCanvas.addEventListener('drop', function(e) {
        e.preventDefault();
        dropCanvas.classList.remove('drag-over'); // <-- yeh line add karo

        if (!draggedFieldType) return;

        const newField = {
            id: Date.now(),
            type: draggedFieldType,
            label: fieldLabels[draggedFieldType],
            placeholder: '',
            cssClass: '',
            required: false,
            options: ['Option 1', 'Option 2'],
            min: '',
            max: '',
            defaultValue: '',
        };

        formFields.push(newField);
        renderFields();
    });

    function renderOptionsList(field) {
        const optionsList = document.getElementById('optionsList');
        optionsList.innerHTML = '';

        field.options.forEach((option, index) => {
            optionsList.innerHTML += `
                <div class="input-group mb-2">
                    <input type="text"
                        class="form-control"
                        value="${option}"
                        oninput="updateOption(${index}, this.value)">

                    <button type="button"
                            class="btn btn-outline-danger"
                            onclick="removeOption(${index})">
                        ×
                    </button>
                </div>`;
        });
    }

    function updateOption(index, value) {
        const field = formFields.find(item => item.id === selectedFieldId);
        if (!field) return;

        field.options[index] = value;
        renderFields();
    }

    function addOption() {
        const field = formFields.find(item => item.id === selectedFieldId);
        if (!field) return;

        field.options.push('New Option');
        renderOptionsList(field);
        renderFields();
    }

    function removeOption(index) {
        const field = formFields.find(item => item.id === selectedFieldId);
        if (!field) return;

        field.options.splice(index, 1);
        renderOptionsList(field);
        renderFields();
    }

    function renderFields() {
        dropCanvas.innerHTML = '';

        if (formFields.length === 0) {
            dropCanvas.innerHTML = `
                <div id="emptyState" class="text-center py-md-5 mt-5 h-100 d-flex align-items-center justify-content-center">
               
                            <div >
                                <div class="illo d-flex align-items-center justify-content-center ">
                                <div class="illo-bg position-relative">
                                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="3" y="3" width="13" height="13" rx="3" fill="#ccc"/>
                                    <rect x="20" y="3" width="13" height="13" rx="3" fill="#ccc"/>
                                    <rect x="3" y="20" width="13" height="13" rx="3" fill="#ccc"/>
                                    <rect x="20" y="20" width="13" height="6" rx="3" fill="#ccc"/>
                                    <rect x="20" y="29" width="6" height="4" rx="2" fill="#ddd"/>
                                    <rect x="28" y="29" width="5" height="4" rx="2" fill="#ddd"/>
                                    </svg>
                                                                    <div class="plus-badge"><i class="bi  bi-plus"></i></div>

                                </div>
                                </div>
                                <div class="mt-4">
                                <h4>Your form is empty</h4>
                                <p class="text-muted">Add fields from the right panel to start<br/> building your form</p>
                                <button  class="empty-add-btn rounded-md px-3 py-2" onclick="switchPanel('add')">
                              <i class="bi bi-plus"></i> Add your  field
                                </button>
</div>
                </div>`;
            return;
        }

        formFields.forEach(field => {
            const card = document.createElement('div');
            card.className = `field-card p-3 c-${field.type}`;

            card.innerHTML = `
            

                <div class="d-flex justify-content-between mb-2 flex-wrap gap-1">
                <div class="d-flex gap-1 align-items-center">
                <div class="field-icon-wrap c-${field.type}">
                    <i class="bi ${fieldIcons[field.type] || 'bi-square'}"></i>
                </div>
                <strong>
                        ${field.label}
                        ${field.required ? '<span class="text-danger">*</span>' : ''}
                    </strong>
                    </div>
                    <div class="action-icon">
             
                        <button type="button" class="btn arrowup" onclick="moveUp(${field.id})"><i class="bi bi-arrow-up"></i></button>
                        <button type="button" class="btn arrowup" onclick="moveDown(${field.id})"><i class="bi bi-arrow-down"></i></button>
                        <button type="button" class="btn copy" onclick="editField(${field.id})"><i class="bi bi-pencil"></i></button>
                        <button type="button" class="btn copy" onclick="duplicateField(${field.id})"><i class="bi bi-files"></i></button>
                        <button type="button" class="btn delete" onclick="deleteField(${field.id})"><i class="bi bi-trash"></i></button>
                    </div>
                    
                </div>
    <div class="ms-sm-6 ms-md-0 ms-lg-6">
    ${getFieldPreview(field)}
</div>
`;
            dropCanvas.appendChild(card);

        });

    }
    const fieldIcons = {
        text: 'bi-input-cursor-text',
        textarea: 'bi-text-paragraph',
        number: 'bi-123',
        email: 'bi-envelope',
        phone: 'bi-telephone',
        dropdown: 'bi-chevron-down',
        radio: 'bi-record-circle',
        checkbox: 'bi-check2-square',
        date: 'bi-calendar3',
        file: 'bi-cloud-upload',
        title: 'bi-type-h1',
        description: 'bi-card-text',
        hidden: 'bi-eye-slash',
        state: 'bi bi-geo-alt',
        city: 'bi bi-buildings',
        statecity: 'bi bi-map',
        newline: 'bi bi-arrow-return-left',
        pagebreak: 'bi bi-file-break'

    };

    function getFieldPreview(field) {
        if (field.type === 'textarea') {
            return `<textarea class="form-control ${field.cssClass}" placeholder="${field.placeholder}" disabled></textarea>`;
        }

        if (field.type === 'dropdown') {
            return `
            <select class="form-control ${field.cssClass}" disabled>
                ${field.options.map(option => `<option>${option}</option>`).join('')}
            </select>
        `;
        }

        if (field.type === 'radio') {
            return `
            <div class="${field.cssClass}">
                ${field.options.map(option => `
                    <label class="me-3">
                        <input type="radio" disabled> ${option}
                    </label>
                `).join('')}
            </div>
        `;
        }

        if (field.type === 'checkbox') {
            return `
            <div class="${field.cssClass}">
                ${field.options.map(option => `
                    <label class="me-3">
                        <input type="checkbox" disabled> ${option}
                    </label>
                `).join('')}
            </div>
        `;
        }

        if (field.type === 'date') {
            return `<input type="date" class="form-control ${field.cssClass}" disabled>`;
        }

        if (field.type === 'file') {
            return `<input type="file" class="form-control ${field.cssClass}" disabled>`;
        }
        if (field.type === 'title') {
            return `<strong>${field.label}</strong>`;
        }

        if (field.type === 'description') {
            return `<p>${field.defaultValue || 'Description Text'}</p>`;
        }

        if (field.type === 'newline') {
            return `<br>`;
        }

        if (field.type === 'pagebreak') {
            return `<hr style="border-top:2px dashed #999;">`;
        }

        if (field.type === 'hidden') {
            return `
            <input type="text"
                class="form-control"
                value="${field.defaultValue || ''}"
                disabled>
        `;
        }

        if (field.type === 'state') {
            return `
            <select class="form-control" disabled>
                <option>Gujarat</option>
                <option>Maharashtra</option>
            </select>
        `;
        }

        if (field.type === 'city') {
            return `
            <select class="form-control" disabled>
                <option>Ahmedabad</option>
                <option>Rajkot</option>
            </select>
        `;
        }

        if (field.type === 'statecity') {
            return `
            <div class="row">
                <div class="col-6">
                    <select class="form-control" disabled>
                        <option>State</option>
                    </select>
                </div>
                <div class="col-6">
                    <select class="form-control" disabled>
                        <option>City</option>
                    </select>
                </div>
            </div>
        `;
        }

        return `<input type="${field.type}" class="form-control ${field.cssClass}" placeholder="${field.placeholder}" disabled>`;
    }



    document.querySelectorAll('.field-tile').forEach(tile => {

    tile.addEventListener('click', function () {

        if (window.innerWidth > 1199) return; // Desktop par kuch nahi

        const type = this.dataset.type;

        const newField = {
            id: Date.now(),
            type: type,
            label: fieldLabels[type],
            placeholder: '',
            cssClass: '',
            required: false,
            options: ['Option 1', 'Option 2'],
            min: '',
            max: '',
            defaultValue: ''
        };

        formFields.push(newField);
        renderFields();
    });

});
    function editField(id) {
        selectedFieldId = id;

        const field = formFields.find(item => item.id === id);
        const isOptionField = ['dropdown', 'radio', 'checkbox'].includes(field.type);
        if (!field) return;

        document.getElementById('addFieldsPanel').classList.add('d-none');
        document.getElementById('fieldOptionsPanel').classList.remove('d-none');

        document.getElementById('addFieldsTab').classList.remove('active');
        document.getElementById('fieldOptionsTab').classList.add('active');

        document.getElementById('optionLabel').value = field.label;
        document.getElementById('optionPlaceholder').value = field.placeholder || '';
        document.getElementById('optionClass').value = field.cssClass || '';
        document.getElementById('optionRequired').checked = field.required || false;
        document.getElementById('optionsWrapper').classList.toggle('d-none', !isOptionField);

        if (isOptionField) {
            renderOptionsList(field);
        }
        document.getElementById('optionMin').value = field.min || '';
        document.getElementById('optionMax').value = field.max || '';
        document.getElementById('optionDefault').value = field.defaultValue || '';

        // ✅ YAHAN SE ADD KARO
        const showMinMax = ['text', 'textarea'].includes(field.type);
        const showDefault = ['text', 'number', 'email', 'hidden'].includes(field.type);
        const showPlaceholder = [
            'text',
            'textarea',
            'number',
            'email',
            'phone'
        ].includes(field.type);



        document.getElementById('wrap_placeholder')
            .classList.toggle('d-none', !showPlaceholder);



        const showConstraints = [
            'text',
            'number',
            'email',
            'hidden',
            'dropdown',
            'radio',
            'checkbox',
            'textarea'
        ].includes(field.type);

        document.getElementById('constraintsWrapper')
            .classList.toggle('d-none', !showConstraints);

        document.getElementById('wrap_minmax').classList.toggle('d-none', !showMinMax);
        document.getElementById('wrap_default').classList.toggle('d-none', !showDefault);
        document.getElementById('optionPlaceholder').closest('.mb-3') &&
            document.getElementById('optionPlaceholder').closest('.placeholder-wrap')?.classList.toggle('d-none', !showPlaceholder);
    }


    function duplicateField(id) {
        const index = formFields.findIndex(field => field.id === id);
        if (index === -1) return;

        const copiedField = {
            ...formFields[index],
            id: Date.now()
        };

        formFields.splice(index + 1, 0, copiedField);
        renderFields();
    }


    function deleteField(id) {
        if (!confirm('Are you sure you want to delete this field?')) {
            return;
        }

        formFields = formFields.filter(field => field.id !== id);

        if (selectedFieldId === id) {
            selectedFieldId = null;
        }

        showAddFieldsPanel();

        renderFields();
    }

    function updateSelectedField() {
        const field = formFields.find(item => item.id === selectedFieldId);
        if (!field) return;

        field.label = document.getElementById('optionLabel').value;
        field.placeholder = document.getElementById('optionPlaceholder').value;
        field.cssClass = document.getElementById('optionClass').value;
        field.required = document.getElementById('optionRequired').checked;
        field.min = document.getElementById('optionMin').value;
        field.max = document.getElementById('optionMax').value;
        field.defaultValue = document.getElementById('optionDefault').value;

        renderFields();
    }

    document.getElementById('optionLabel').addEventListener('input', updateSelectedField);
    document.getElementById('optionPlaceholder').addEventListener('input', updateSelectedField);
    document.getElementById('optionClass').addEventListener('input', updateSelectedField);
    document.getElementById('optionRequired').addEventListener('change', updateSelectedField);

    document.getElementById('addFieldsTab').addEventListener('click', showAddFieldsPanel);
    document.getElementById('optionMin').addEventListener('input', updateSelectedField);
    document.getElementById('optionMax').addEventListener('input', updateSelectedField);
    document.getElementById('optionDefault').addEventListener('input', updateSelectedField);

    function showAddFieldsPanel() {
        document.getElementById('addFieldsPanel').classList.remove('d-none');
        document.getElementById('fieldOptionsPanel').classList.add('d-none');

        document.getElementById('addFieldsTab').classList.add('active');
        document.getElementById('fieldOptionsTab').classList.remove('active');
    }

  
    document.getElementById('nextBtn').addEventListener('click', function() {

    const formSchema = {
        title: document.getElementById('formTitle').value,
        fields: formFields.map(field => ({
            id: field.id,
            type: field.type,
            label: field.label,
            ...(field.placeholder ? { placeholder: field.placeholder } : {}),
            ...(field.cssClass ? { cssClass: field.cssClass } : {}),
            ...(field.required ? { required: true } : {}),
            ...(['dropdown', 'radio', 'checkbox'].includes(field.type) ? { options: field.options } : {}),
            ...(field.min ? { min: field.min } : {}),
            ...(field.max ? { max: field.max } : {}),
            ...(field.defaultValue ? { defaultValue: field.defaultValue } : {})
        }))
    };

    document.getElementById('jsonOutput').textContent =
        JSON.stringify(formSchema, null, 2);

    new bootstrap.Modal(
        document.getElementById('jsonModal')
    ).show();
});
    document.getElementById('cancelBtn').addEventListener('click', function() {
        if (confirm('Are you sure you want to clear the form?')) {
            formFields = [];
            selectedFieldId = null;

            document.getElementById('formTitle').value = '';
            document.getElementById('titleCount').innerText = '0';

            showAddFieldsPanel();
            renderFields();
        }
    });

    function moveUp(id) {
        const index = formFields.findIndex(f => f.id === id);

        if (index <= 0) return;

        [formFields[index], formFields[index - 1]] = [formFields[index - 1], formFields[index]];

        renderFields();
    }

    function moveDown(id) {
        const index = formFields.findIndex(f => f.id === id);

        if (index === -1 || index === formFields.length - 1) return;

        [formFields[index], formFields[index + 1]] = [formFields[index + 1], formFields[index]];

        renderFields();
    }
</script>
@endsection