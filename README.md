Laravel Form Builder
Setup

composer install

cp .env.example .env

php artisan key:generate

php artisan serve
Open:
http://127.0.0.1:8000

Features
•   Create UI 
•	Drag & Drop Form Builder
•	Field Configuration Panel
•	JSON Schema Generation
•	Delete Confirmation
•	Drag-over Visual Feedback
•	Responsive UI 

Drag & Drop Library Choice

Assumptions
•	Generated JSON is used as the final output format.
•	State/City fields are represented using placeholder options.
•	Mobile devices use tap-to-add as a fallback interaction when drag-and-drop is unavailable.



Sample JSON Output
{
  "title": "",
  "fields": [
    {
      "id": 1781193626829,
      "type": "text",
      "label": "Hello",
      "placeholder": "Name",
      "min": "20"
    },
    {
      "id": 1781193627993,
      "type": "number",
      "label": "Number Input",
      "placeholder": "Number",
      "required": true,
      "defaultValue": "20"
    },
    {
      "id": 1781193629136,
      "type": "phone",
      "label": "Phone Input",
      "placeholder": "Numbers",
      "required": true
    },
    {
      "id": 1781193630170,
      "type": "newline",
      "label": "New Line"
    },
    {
      "id": 1781193631990,
      "type": "checkbox",
      "label": "Capital of India",
      "options": [
        "Delhi",
        "Jaipur"
      ]
    }
  ]
}