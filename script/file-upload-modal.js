document.querySelectorAll('.file-upload-btn').forEach((openBtn) => {
    openBtn.addEventListener('click', (e) => {
        e.preventDefault(); 

        const container = openBtn.closest('.file-upload-container');
        if (!container) return;

        let modalContainer = container.querySelector('#modalContainer');
        if (!modalContainer) {
            modalContainer = document.createElement('div');
            modalContainer.id = 'modalContainer';
            modalContainer.style.display = 'none';
            container.appendChild(modalContainer);
        }

        const courseCode = openBtn.getAttribute('data-course');
        const sectionId = openBtn.getAttribute('data-section');

        const params = new URLSearchParams();
        if (courseCode) params.append('course', courseCode);
        if (sectionId) params.append('section', sectionId);

        fetch('components/file-upload.php?' + params.toString())
            .then(response => response.text())
            .then(html => {
                modalContainer.innerHTML = html;
                modalContainer.style.display = 'flex';

                const closeBtn = modalContainer.querySelector('#closeModalBtn');
                if (closeBtn) {
                    closeBtn.addEventListener('click', () => {
                        modalContainer.style.display = 'none';
                    });
                }

                modalContainer.addEventListener('click', (evt) => {
                    if (evt.target === modalContainer) {
                        modalContainer.style.display = 'none';
                    }
                });

                // populate hidden fields
                const courseInput = modalContainer.querySelector('#modalCourseCode');
                const sectionInput = modalContainer.querySelector('#modalSectionId');
                if (courseInput) courseInput.value = courseCode || '';
                if (sectionInput) sectionInput.value = sectionId || '';

                // Native form submit will post and redirect; no JS upload
            })
            .catch(err => console.error('Failed to load modal:', err));
    });


});
