
// Import Quill
import Quill from 'quill';
import 'quill/dist/quill.snow.css'; // Import Quill's styles

document.addEventListener("DOMContentLoaded", function () {
    console.log("DOM fully loaded. Initializing Quill...");

    let quillElement = document.querySelector("#contentBody");

    if (quillElement) { // Ensure Quill only runs if the element exists
        var quill = new Quill(quillElement, {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ header: [1, 2, false] }],
                    ['bold', 'italic', 'underline'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link', 'image'],
                    ['clean'] // Remove formatting
                ]
            }
        });

        document.querySelector("form").onsubmit = function () {
            document.querySelector("#contentInput").value = quill.root.innerHTML;
        };
    }
});
