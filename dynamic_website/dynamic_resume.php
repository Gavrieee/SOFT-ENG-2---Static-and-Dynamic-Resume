<?php

$animation_hover1 = 'transition delay-150 duration-300 ease-in-out hover:-translate-y-1 hover:scale-103 hover:bg-top-color';
$hover_ring = 'hover:ring-2 hover:ring-offset-0 hover:ring-green-700';
$add_button_style = 'add-btn hidden bg-green-700 text-white px-3 py-1.5 rounded-full text-xs active:bg-green-800 active:ring-2 active:ring-green-700 transition-colors duration-150 font-medium';
$hover_background = 'space-y-2 hover:bg-gray-50d rounded-lg p-3 pt-1.5';


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dynamic Resume</title>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    "green-700": "#3d8036",
                    heading: "#ffffff",
                },
            },
        },
    };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-4 gap-4">

    <div class="max-w-8xl h-full mx-auto flex flex-col space-y-5">

        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 p-3 bg-white rounded-md shadow-md shadow-gray-400 pb-10 <?php echo $animation_hover;
        $hover_ring ?>">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Resume</h1>
                <p class="text-sm text-gray-600">Viewing is public. Editing requires login.</p>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <a href="login.php" class="text-green-700 hover:font-medium" id="login-link">Admin login</a>
                <span id="login-status" class="text-sm text-green-600 font-medium"></span>
                <button type="button" id="logout-btn"
                    class="hidden bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm transition font-medium <?php echo $add_button_style ?>">Logout</button>
            </div>
        </header>
        <div class="border shadow-lg shadow-gray-400 rounded-lg bg-white <?php echo $animation_hover ?>">
            <!-- top content -->
            <div class="flex rounded-t-lg bg-green-700 sm:px-2 w-full">
                <div
                    class="h-40 w-40 overflow-hidden rounded-md sm:rounded-full sm:relative sm:p-0 top-10 left-5 p-3 border-8 border-green-700 hover:scale-105 hover:border-15 <?php echo $animation_hover ?>">
                    <img class="bg-white object-cover h-full w-full" src="img/Talaboc_Alt_Profile.png" />
                </div>

                <div class="w-2/3 sm:text-center pl-5 mt-10 text-start text-white">
                    <p id="about-name" class="font-poppins font-bold text-heading sm:text-4xl text-2xl">Your Name</p>
                    <p id="about-headline" class="">Headline</p>
                    <p id="about-location" class="text-sm">Location</p>
                </div>
            </div>
            <!-- main content -->
            <div class="p-5 px-8 pb-8">
                <div class="flex flex-col sm:flex-row sm:mt-10 gap-3">
                    <div class="flex flex-col sm:w-1/3 space-y-6">
                        <!-- My contact -->
                        <section class=" <?php echo $animation_hover . " " . $hover_background ?>">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h2 class="text-lg font-poppins font-bold text-green-700 ">
                                        My Contact</h2>
                                    <div class="border-2 w-20 border-green-700 my-1"></div>
                                </div>
                                <button data-section="contacts" class="<?php echo $add_button_style; ?>">Add</button>
                            </div>
                            <div id="contacts-list" class="space-y-2"></div>
                        </section>

                        <!-- Skills -->
                        <section class=" <?php echo $animation_hover . " " . $hover_background ?>">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h2 class="text-lg font-poppins font-bold text-green-700">Skills</h2>
                                    <div class="border-2 w-20 border-green-700 my-1"></div>
                                </div>
                                <button data-section="skills" class="<?php echo $add_button_style; ?>">Add</button>
                            </div>
                            <div id="skills-list" class="space-y-2"></div>
                        </section>

                        <!-- Education Background -->
                        <section class=" <?php echo $animation_hover . " " . $hover_background ?>">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h2 class="text-xl font-bold text-green-700 font-poppins">Education Background</h2>
                                    <div class="w-16 h-[3px] bg-green-700 mt-2 mb-2 rounded-full"></div>
                                </div>
                                <button data-section="education" class="<?php echo $add_button_style; ?>">Add</button>
                            </div>
                            <div id="education-list" class="space-y-4"></div>
                        </section>
                    </div>

                    <div class="flex flex-col sm:w-2/3 space-y-6">
                        <!-- About me -->
                        <section class=" <?php echo $animation_hover . " " . $hover_background ?>">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h2 class="text-lg font-poppins font-bold text-green-700">About Me</h2>
                                    <div class="border-2 w-20 border-green-700 my-1"></div>
                                </div>
                                <button data-section="about" class="<?php echo $add_button_style; ?>">Edit</button>
                            </div>
                            <p id="about-bio"
                                class="text-gray-700 text-sm leading-6 hover:ring-1 hover:ring-green-700 transition-all duration-150 rounded-md bg-white px-3 py-2">
                                Add your bio.</p>
                        </section>

                        <!-- Professional Experience -->
                        <section class=" <?php echo $animation_hover . " " . $hover_background ?>">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h2 class="text-lg font-poppins font-bold text-green-700">Personal Experience</h2>
                                    <div class="border-2 w-20 border-green-700 my-1"></div>
                                </div>
                                <button data-section="experience" class="<?php echo $add_button_style; ?>">Add</button>
                            </div>
                            <div id="experience-list" class="space-y-4"></div>
                        </section>

                        <!-- Projects -->
                        <section class=" <?php echo $animation_hover . " " . $hover_background ?>">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h2 class="text-lg font-poppins font-bold text-green-700">Projects</h2>
                                    <div class="border-2 w-20 border-green-700 my-1"></div>
                                </div>
                                <button data-section="projects" class="<?php echo $add_button_style; ?>">Add</button>
                            </div>
                            <div id="projects-list" class="space-y-4"></div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="modal-backdrop" class="hidden fixed inset-0 bg-black/50 z-40"></div>
    <div id="modal" class="hidden fixed inset-0 z-50 items-center justify-center px-4">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-xl">
            <div class="flex items-center justify-between border-b px-4 py-3">
                <h3 id="modal-title" class="text-lg font-semibold">Edit</h3>
                <button id="modal-close" class="text-gray-500 hover:text-gray-700">✕</button>
            </div>
            <form id="modal-form" class="p-4 space-y-3" enctype="multipart/form-data">
                <div id="modal-fields" class="space-y-3"></div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" id="modal-cancel"
                        class="px-3 py-1 rounded border text-sm text-gray-700 hover:bg-gray-100">Cancel</button>
                    <button type="submit"
                        class="px-4 py-1 rounded bg-green-700 text-white text-sm hover:opacity-90">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    const apiUrl = 'api.php';
    const placeholderIcon = 'uploads/placeholder.svg';
    const state = {
        about: null,
        experience: [],
        projects: [],
        skills: [],
        education: [],
        contacts: [],
        authed: false,
    };

    const sectionFields = {
        about: [{
                name: 'full_name',
                label: 'Full Name',
                type: 'text',
                required: true
            },
            {
                name: 'headline',
                label: 'Headline',
                type: 'text',
                required: true
            },
            {
                name: 'location',
                label: 'Location',
                type: 'text',
                required: true
            },
            {
                name: 'bio',
                label: 'Bio',
                type: 'textarea',
                required: true
            },
        ],
        experience: [{
                name: 'role',
                label: 'Role',
                type: 'text',
                required: true
            },
            {
                name: 'company',
                label: 'Company',
                type: 'text',
                required: true
            },
            {
                name: 'location',
                label: 'Location',
                type: 'text'
            },
            {
                name: 'start_date',
                label: 'Start Date',
                type: 'date'
            },
            {
                name: 'end_date',
                label: 'End Date',
                type: 'date'
            },
            {
                name: 'description',
                label: 'Description',
                type: 'textarea'
            },
        ],
        projects: [{
                name: 'title',
                label: 'Title',
                type: 'text',
                required: true
            },
            {
                name: 'link',
                label: 'Link',
                type: 'text'
            },
            {
                name: 'stack',
                label: 'Stack',
                type: 'text'
            },
            {
                name: 'summary',
                label: 'Summary',
                type: 'textarea'
            },
        ],
        skills: [{
                name: 'name',
                label: 'Skill',
                type: 'text',
                required: true
            },
            {
                name: 'level',
                label: 'Level',
                type: 'select',
                options: ['Beginner', 'Intermediate', 'Advanced'],
                required: true
            },
            {
                name: 'icon',
                label: 'Icon (SVG)',
                type: 'file'
            },
        ],
        education: [{
                name: 'school',
                label: 'School',
                type: 'text',
                required: true
            },
            {
                name: 'degree',
                label: 'Degree',
                type: 'text',
                required: true
            },
            {
                name: 'field',
                label: 'Field',
                type: 'text'
            },
            {
                name: 'start_year',
                label: 'Start Year',
                type: 'text'
            },
            {
                name: 'end_year',
                label: 'End Year',
                type: 'text'
            },
        ],
        contacts: [{
                name: 'type',
                label: 'Type',
                type: 'select',
                options: ['Email', 'Phone', 'LinkedIn', 'GitHub', 'Facebook', 'Twitter', 'Other'],
                required: true
            },
            {
                name: 'value',
                label: 'Value',
                type: 'text',
                required: true
            },
            {
                name: 'icon',
                label: 'Icon (SVG) (optional)',
                type: 'file'
            },
        ],
    };

    const modal = document.getElementById('modal');
    const modalBackdrop = document.getElementById('modal-backdrop');
    const modalFields = document.getElementById('modal-fields');
    const modalTitle = document.getElementById('modal-title');
    const modalForm = document.getElementById('modal-form');
    let modalState = {
        section: '',
        mode: 'create',
        id: null
    };

    function showModal(section, mode = 'create', data = {}) {
        modalState = {
            section,
            mode,
            id: data.id ?? null
        };
        modalTitle.textContent = `${mode === 'create' ? 'Add' : 'Edit'} ${section}`;
        modalFields.innerHTML = '';

        sectionFields[section].forEach(field => {
            const wrapper = document.createElement('label');
            wrapper.className = 'flex flex-col gap-1 text-sm text-gray-700';
            wrapper.innerHTML = `<span>${field.label}${field.required ? ' *' : ''}</span>`;

            let input;
            if (field.type === 'textarea') {
                input = document.createElement('textarea');
                input.className =
                    'border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-700';
                input.name = field.name;
                input.value = data[field.name] ?? '';
            } else if (field.type === 'select') {
                input = document.createElement('select');
                input.className =
                    'border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-700';
                input.name = field.name;
                field.options.forEach(opt => {
                    const option = document.createElement('option');
                    option.value = opt;
                    option.textContent = opt;
                    if ((data[field.name] ?? '') === opt) {
                        option.selected = true;
                    }
                    input.appendChild(option);
                });
            } else {
                input = document.createElement('input');
                input.type = field.type;
                input.name = field.name;
                input.className =
                    'border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-700';
                if (field.type !== 'file') {
                    input.value = data[field.name] ?? '';
                }
            }
            if (field.required) input.required = true;
            wrapper.appendChild(input);
            modalFields.appendChild(wrapper);
        });

        // If creating/editing contacts, add a hidden field to carry the chosen svg icon path
        if (section === 'contacts') {
            const iconMap = {
                'Email': 'email-svgrepo-com.svg',
                'Phone': 'phone-calling-svgrepo-com.svg',
                'LinkedIn': 'linkedin-svgrepo-com.svg',
                'GitHub': 'github-svgrepo-com.svg',
                'Facebook': 'facebook-176-svgrepo-com.svg',
                'Twitter': 'twitter-3-svgrepo-com.svg',
            };

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'icon_choice';
            hidden.value = '';

            const typeSelect = modalFields.querySelector('select[name="type"]');
            if (typeSelect) {
                const setHidden = () => {
                    const v = typeSelect.value;
                    hidden.value = iconMap[v] ? `svg_icon/${iconMap[v]}` : '';
                };
                setHidden();
                typeSelect.addEventListener('change', setHidden);
            }

            modalFields.appendChild(hidden);
        }

        modalBackdrop.classList.remove('hidden');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modalBackdrop.classList.add('hidden');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modalForm.reset();
    }

    document.getElementById('modal-close').addEventListener('click', closeModal);
    document.getElementById('modal-cancel').addEventListener('click', closeModal);

    async function fetchAll() {
        const res = await fetch(`${apiUrl}?section=all`, {
            credentials: 'same-origin'
        });
        const data = await res.json();
        state.about = data.about;
        state.experience = data.experience || [];
        state.projects = data.projects || [];
        state.skills = data.skills || [];
        state.education = data.education || [];
        state.contacts = data.contacts || [];
        state.authed = !!data.authed;
        render();
    }

    function render() {
        renderAbout();
        renderContacts();
        renderSkills();
        renderEducation();
        renderExperience();
        renderProjects();
        toggleAuthedUI();
    }

    function toggleAuthedUI() {
        document.querySelectorAll('.add-btn').forEach(btn => {
            if (state.authed) {
                btn.classList.remove('hidden');
            } else {
                btn.classList.add('hidden');
            }
        });
        const loginStatus = document.getElementById('login-status');
        const logoutBtn = document.getElementById('logout-btn');
        const loginLink = document.getElementById('login-link');
        if (state.authed) {
            loginStatus.textContent = 'Access Granted';
            logoutBtn.classList.remove('hidden');
            if (loginLink) loginLink.classList.add('hidden');
        } else {
            loginStatus.textContent = '';
            logoutBtn.classList.add('hidden');
            if (loginLink) loginLink.classList.remove('hidden');
        }
    }

    function renderAbout() {
        const about = state.about || {};
        document.getElementById('about-name').textContent = about.full_name || 'Your Name';
        document.getElementById('about-headline').textContent = about.headline || 'Headline';
        document.getElementById('about-location').textContent = about.location || 'Location';
        document.getElementById('about-bio').textContent = about.bio || 'Add your bio.';
    }

    function renderContacts() {
        const container = document.getElementById('contacts-list');
        container.innerHTML = '';
        state.contacts.forEach(item => {
            const row = document.createElement('div');
            row.className =
                'flex items-center justify-between bg-white px-3 py-2 rounded-md hover:ring-1 hover:ring-green-700 transition-all duration-150';
            row.innerHTML = `
                    <div class="flex items-center gap-3">
                        <img src="${item.icon_path || placeholderIcon}" class="h-5 w-5" alt="${item.type}" />
                        <div>
                            <div class="text-sm font-semibold text-gray-800">${item.type}</div>
                            <div class="text-sm text-gray-600">${item.value}</div>
                        </div>
                    </div>
                    ${state.authed ? actionButtons(item, 'contacts') : ''}
                `;
            container.appendChild(row);
        });
    }

    function renderSkills() {
        const container = document.getElementById('skills-list');
        container.innerHTML = '';
        state.skills.forEach(item => {
            const row = document.createElement('div');
            row.className =
                'flex items-center justify-between bg-white px-3 py-2 rounded-md hover:ring-1 hover:ring-green-700 transition-all duration-150';
            row.innerHTML = `
                    <div class="flex items-center gap-3">
                        <img src="${item.icon_path || placeholderIcon}" class="h-5 w-5" alt="${item.name}" />
                        <div>
                            <div class="text-sm font-semibold text-gray-800">${item.name}</div>
                            <div class="text-xs text-gray-600">${item.level || ''}</div>
                        </div>
                    </div>
                    ${state.authed ? actionButtons(item, 'skills') : ''}
                `;
            container.appendChild(row);
        });
    }

    function renderEducation() {
        const container = document.getElementById('education-list');
        container.innerHTML = '';
        state.education.forEach(item => {
            const row = document.createElement('div');
            row.className = 'relative border-l-2 border-green-700 pl-4';
            row.innerHTML = `
                <div class="bg-white px-3 py-2 rounded-md hover:ring-1 hover:ring-green-700 transition-all duration-150">
                    <div class="flex justify-between">
                        <div>
                            <p class="text-green-700 font-semibold text-sm tracking-wide">${item.degree || ''}</p>
                            <p class="text-sm font-medium text-gray-800">${item.school || ''}</p>
                            <p class="text-xs text-gray-600">${item.field || ''}</p>
                        </div>
                        <p class="text-xs font-semibold text-gray-600">${item.start_year || ''} - ${item.end_year || ''}</p>
                    </div>
                    ${state.authed ? `<div class="mt-2">${actionButtons(item, 'education')}</div>` : ''}
                </div>
                `;
            container.appendChild(row);
        });
    }

    function renderExperience() {
        const container = document.getElementById('experience-list');
        container.innerHTML = '';

        function formatMonthYear(dateStr) {
            if (!dateStr) return '';
            // dateStr expected as YYYY-MM-DD from input[type=date]
            const d = new Date(dateStr);
            if (isNaN(d)) return dateStr;
            return d.toLocaleString('default', {
                month: 'long',
                year: 'numeric'
            });
        }
        state.experience.forEach(item => {
            const row = document.createElement('div');
            row.className =
                'hover:ring-1 hover:ring-green-700 transition-all duration-150 rounded-md bg-white px-3 py-2';
            const start = formatMonthYear(item.start_date);
            const end = formatMonthYear(item.end_date);
            const range = start && end ? `${start} - ${end}` : (start ? start : (end ? end : ''));
            row.innerHTML = `
                    <div class="flex flex-col gap-1">
                        <div class="text-lg font-bold text-gray-700">${item.company || ''} <span class="text-gray-500">|</span> ${item.role || ''}</div>
                        <div class="text-sm font-semibold text-gray-700">${range}</div>
                        <p class="text-sm text-gray-700 whitespace-pre-line">${item.description || ''}</p>
                        ${state.authed ? `<div class="mt-1">${actionButtons(item, 'experience')}</div>` : ''}
                    </div>
                `;
            container.appendChild(row);
        });
    }

    function renderProjects() {
        const container = document.getElementById('projects-list');
        container.innerHTML = '';

        function chooseLinkIcon(link) {
            const linkFallback = 'svg_icon/link-svgrepo-com.svg';
            if (!link) return linkFallback;
            try {
                const url = new URL(link.startsWith('http') ? link : `https://${link}`);
                const host = url.hostname.toLowerCase();
                const map = {
                    'github.com': 'svg_icon/github-svgrepo-com.svg',
                    'linkedin.com': 'svg_icon/linkedin-svgrepo-com.svg',
                    'twitter.com': 'svg_icon/twitter-3-svgrepo-com.svg',
                    'facebook.com': 'svg_icon/facebook-176-svgrepo-com.svg',
                };
                for (const key in map) {
                    if (host.includes(key)) return map[key];
                }
            } catch (e) {
                // fall through
            }
            return linkFallback;
        }
        state.projects.forEach(item => {
            const row = document.createElement('div');
            row.className =
                'bg-white px-3 py-2 rounded-md hover:ring-1 hover:ring-green-700 transition-all duration-150 rounded-md bg-white px-3 py-2';
            const linkIcon = chooseLinkIcon(item.link);
            const linkHtml = item.link ?
                `<a href="${item.link}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center"><img src="${linkIcon}" class="h-5 w-5" alt="Open project link"/></a>` :
                '';
            row.innerHTML = `
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center gap-3">
                            <div class="text-lg font-semibold text-gray-700">${item.title || ''}</div>
                            ${linkHtml}
                        </div>
                        <div class="text-xs text-gray-600">${item.stack || ''}</div>
                        <p class="text-sm text-gray-700 whitespace-pre-line">${item.summary || ''}</p>
                        ${state.authed ? `<div class="mt-1">${actionButtons(item, 'projects')}</div>` : ''}
                    </div>
                `;
            container.appendChild(row);
        });
    }

    function actionButtons(item, section) {
        return `
                <div class="flex gap-2 text-xs">
                    <button data-id="${item.id}" data-section="${section}" data-mode="edit" class="edit-btn text-yellow-600 hover:font-medium transition-all duration-150">Edit</button>
                    <button data-id="${item.id}" data-section="${section}" data-mode="delete" class="delete-btn text-red-600 hover:font-medium transition-all duration-150">Delete</button>
                </div>
            `;
    }

    document.addEventListener('click', (e) => {
        const addBtn = e.target.closest('.add-btn');
        if (addBtn) {
            e.preventDefault();
            const section = addBtn.dataset.section;
            const existing = section === 'about' ? state.about || {} : {};
            showModal(section, section === 'about' && state.about ? 'update' : 'create', existing);
        }

        const editBtn = e.target.closest('.edit-btn');
        if (editBtn) {
            const section = editBtn.dataset.section;
            const id = Number(editBtn.dataset.id);
            const record = findRecord(section, id);
            showModal(section, 'update', record);
        }

        const deleteBtn = e.target.closest('.delete-btn');
        if (deleteBtn) {
            const section = deleteBtn.dataset.section;
            const id = Number(deleteBtn.dataset.id);
            if (confirm('Delete this item?')) {
                mutate(section, 'delete', {
                    id
                });
            }
        }
    });

    function findRecord(section, id) {
        if (section === 'about') return state.about;
        return (state[section] || []).find((item) => Number(item.id) === Number(id)) || {};
    }

    modalForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(modalForm);
        formData.append('section', modalState.section);
        formData.append('action', modalState.mode === 'create' ? 'create' : 'update');
        if (modalState.mode === 'update' && modalState.id) {
            formData.append('id', modalState.id);
        }
        mutate(modalState.section, formData.get('action'), formData, true);
    });

    async function mutate(section, action, data, isFormData = false) {
        try {
            const options = {
                method: 'POST',
                credentials: 'same-origin',
            };
            if (isFormData) {
                options.body = data;
            } else {
                const formData = new FormData();
                formData.append('section', section);
                formData.append('action', action);
                Object.entries(data).forEach(([k, v]) => formData.append(k, v));
                options.body = formData;
            }

            const res = await fetch(apiUrl, options);
            const json = await res.json();
            if (!res.ok) {
                alert(json.error || 'Something went wrong');
                return;
            }
            closeModal();
            await fetchAll();
        } catch (err) {
            alert('Request failed');
        }
    }

    document.getElementById('logout-btn').addEventListener('click', async () => {
        const formData = new FormData();
        formData.append('action', 'logout');
        await fetch(apiUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: formData
        });
        state.authed = false;
        await fetchAll();
    });

    // initial load
    fetchAll();
    </script>
</body>

</html>