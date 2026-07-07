<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php

$correctUsages = array_filter(
    $examples,
    fn($e) => $e['section'] === 'correct_usage'
);

$commonMistakes = array_filter(
    $examples,
    fn($e) => $e['section'] === 'common_mistake'
);

?>

<div class="dashboard-container">

<form
    method="POST"
    action="<?= base_url('/admin/materials/save-builder/' . $material['id']) ?>"
>


<div class="page-header">

    <div class="page-header-left">

        <a
            href="<?= base_url('/admin/modules') ?>"
            class="btn-back"
        >
            <i data-lucide="arrow-left"></i>
            Back
        </a>

        <div>

            <h2>
                <?= esc($material['title']) ?>
            </h2>

            <p>
                Module :
                <strong>
                    <?= esc($material['module_title']) ?>
                </strong>
            </p>

        </div>

    </div>

    <button
        type="submit"
        class="btn-primary btn-action"
    >
        Save Material
    </button>

</div>

<!-- MATERIAL -->

<div class="table-card">

    <div class="form-group">

        <label class="form-label">
            Material Title
        </label>

        <input
            type="text"
            name="title"
            value="<?= esc($material['title']) ?>"
            class="form-control"
            required
        >

    </div>

    <div class="form-group">

        <label class="form-label">
            Description
        </label>

        <textarea
            name="description"
            rows="4"
            class="form-control"
        ><?= esc($material['description']) ?></textarea>
        

    </div>

    <div class="form-group">

        <label class="form-label">
            Estimated Minutes
        </label>

        <input
            type="number"
            name="estimated_minutes"
            value="<?= $material['estimated_minutes'] ?>"
            class="form-control"
        >

    </div>

</div>

<!-- VIDEO -->

<div class="table-card" style="margin-top:20px;">

    <h3>
        Learning Video
    </h3>

    <div class="form-group">

        <label class="form-label">
            Youtube URL
        </label>

        <input
            type="text"
            id="youtubeUrl"
            name="video_url"
            value="<?= esc($video['video_url'] ?? '') ?>"
            class="form-control"
        >

    </div>

    <button
        type="button"
        class="btn-table btn-edit"
        onclick="loadYoutubePreview()"
    >
        Load Preview
    </button>

    <div
        id="youtubePreview"
        style="margin-top:20px;"
    >

        <?php if (!empty($video['video_url'])): ?>

            <iframe
                width="100%"
                height="500"
                src=""
                id="youtubeFrame"
                allowfullscreen
            ></iframe>

        <?php endif; ?>

    </div>

</div>

<!-- CONTENT GRID -->

<div
    style="
        display:grid;
        grid-template-columns:1fr 1fr 1fr;
        gap:20px;
        margin-top:20px;
    "
>

    <!-- EXPLANATION -->

    <div class="table-card">

        <div
            style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:20px;
            "
        >

            <h3 style="margin:0;">
                Explanation
            </h3>

            <button
                type="button"
                class="btn-primary"
                onclick="openExplanationModal()"
            >
                <?= empty($content['explanation'])
                    ? '+ Add Explanation'
                    : 'Edit Explanation' ?>
            </button>

        </div>

        <div class="explanation-preview-wrapper">

            <div id="explanationPreview" class="explanation-preview">

                <?php if (!empty($content['explanation'])): ?>

                    <?= $content['explanation'] ?>

                <?php else: ?>

                    <em>No explanation yet</em>

                <?php endif; ?>

            </div>

        </div>

    </div>

<div class="table-card">


<h3 style="margin-bottom:20px;">
    Examples
</h3>

<h4 style="margin-bottom:15px;">
    Correct Usage
</h4>

<div id="correctUsageContainer">

    <?php foreach($correctUsages as $example): ?>

        <div class="table-card" style="margin-bottom:15px;">

            <div class="form-group">

                <label>
                    Correct Sentence
                </label>

                <textarea
                    name="correct_text[]"
                    rows="3"
                    class="form-control"
                ><?= esc($example['correct_text']) ?></textarea>

                <button
                    type="button"
                    class="btn-delete-mini"
                    onclick="this.closest('.table-card').remove()"
                >
                    Delete
                </button>

            </div>

            <div class="form-group">

                <label>
                    Explanation
                </label>

                <textarea
                    name="correct_explanation[]"
                    rows="3"
                    class="form-control"
                ><?= esc($example['explanation']) ?></textarea>

            </div>

        </div>

    <?php endforeach; ?>

    </div>

    <button
        type="button"
        class="btn-table btn-edit"
        onclick="addCorrectUsage()"
    >
        + Add Correct Usage
    </button>

    <hr style="margin:25px 0;">

    <h4 style="margin-bottom:15px;">
        Common Mistakes
    </h4>

    <div id="commonMistakeContainer">

        <?php foreach($commonMistakes as $example): ?>

            <div class="table-card" style="margin-bottom:15px;">

                <div class="form-group">

                    <label>
                        Incorrect Sentence
                    </label>

                    <textarea
                        name="incorrect_text[]"
                        rows="3"
                        class="form-control"
                    ><?= esc($example['incorrect_text']) ?></textarea>

                    <button
                        type="button"
                        class="btn-delete-mini"
                        onclick="this.closest('.table-card').remove()"
                    >
                        Delete
                    </button>

                </div>

                <div class="form-group">

                    <label>
                        Correct Sentence
                    </label>

                    <textarea
                        name="fixed_text[]"
                        rows="3"
                        class="form-control"
                    ><?= esc($example['correct_text']) ?></textarea>

                </div>

                <div class="form-group">

                    <label>
                        Explanation
                    </label>

                    <textarea
                        name="incorrect_explanation[]"
                        rows="3"
                        class="form-control"
                    ><?= esc($example['explanation']) ?></textarea>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <button
        type="button"
        class="btn-table btn-edit"
        onclick="addCommonMistake()"
    >
        + Add Common Mistake
    </button>

    </div>

    <!-- MINI QUIZ -->

    <div class="table-card">

        <div class="material-section-header">

            <h3>
                Mini Quiz
            </h3>

        </div>

        <div class="form-group">

            <label class="form-label">
                Question Group
            </label>

            <select
                id="questionGroup"
                name="question_group_id"
                class="form-control"
            >

                <option value="">
                    Select Question Group
                </option>

                <?php foreach($questionGroups as $group): ?>

                    <option
                        value="<?= $group['id'] ?>"
                        <?= ($material['question_group_id'] ?? null) == $group['id']
                            ? 'selected'
                            : '' ?>
                    >
                        <?= esc($group['title']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label class="form-label">
                Question Material
            </label>

            <select
                id="questionMaterial"
                name="question_material_id"
                class="form-control"
            >

                <option value="">
                    Select Question Material
                </option>

            </select>

        </div>

        <hr style="margin:20px 0;">

        <div id="questionPreview">

            <div class="empty-state">

                <h3>
                    0 Questions Available
                </h3>

                <p>
                    Select a question material first.
                </p>

            </div>

        </div>

    </div>
</div>


<input
    type="hidden"
    name="explanation"
    id="explanationHidden"
    value="<?= htmlspecialchars($content['explanation'] ?? '') ?>"
>

</form>

</div>

<div id="explanationModal" class="modal-overlay">

    <div
        class="modal-card explanation-modal"
        style="
            width:95%;
            max-width:1300px;
        "
    >

        <div class="modal-header">

            <h3>
                Explanation Editor
            </h3>

        </div>

        <textarea id="explanationEditor"><?= $content['explanation'] ?? '' ?></textarea>

        <div class="modal-actions">

            <button
                type="button"
                class="btn-cancel"
                onclick="closeExplanationModal()"
            >
                Close
            </button>

            <button
                type="button"
                class="btn-primary btn-action"
                onclick="saveExplanation()"
            >
                Save Explanation
            </button>

        </div>

    </div>

</div>

<script>

function addCorrectUsage()
{
    document
    .getElementById('correctUsageContainer')
    .insertAdjacentHTML(
        'beforeend',
        `
        <div class="table-card" style="margin-bottom:15px;">

            <textarea
                name="correct_text[]"
                rows="3"
                class="form-control"
                placeholder="Correct Sentence"
            ></textarea>

            <br>

            <textarea
                name="correct_explanation[]"
                rows="3"
                class="form-control"
                placeholder="Explanation"
            ></textarea>

            <br>

            <button
                type="button"
                class="btn-delete-mini"
                onclick="this.closest('.table-card').remove()"
            >
                Delete
            </button>

        </div>
        `
    );
}

function addCommonMistake()
{
    document
    .getElementById('commonMistakeContainer')
    .insertAdjacentHTML(
        'beforeend',
        `
        <div class="table-card" style="margin-bottom:15px;">

            <textarea
                name="incorrect_text[]"
                rows="3"
                class="form-control"
                placeholder="Incorrect Sentence"
            ></textarea>

            <br>

            <textarea
                name="fixed_text[]"
                rows="3"
                class="form-control"
                placeholder="Correct Sentence"
            ></textarea>

            <br>

            <textarea
                name="incorrect_explanation[]"
                rows="3"
                class="form-control"
                placeholder="Explanation"
            ></textarea>

            <br>

            <button
                type="button"
                class="btn-delete-mini"
                onclick="this.closest('.table-card').remove()"
            >
                Delete
            </button>

        </div>
        `
    );
}

function loadYoutubePreview()
{
    const url =
        document.getElementById('youtubeUrl').value;

    let id = '';

    if(url.includes('watch?v=')){

        id = url.split('watch?v=')[1];

    }else if(url.includes('youtu.be/')){

        id = url.split('youtu.be/')[1];

    }

    document.getElementById('youtubePreview').innerHTML = `
        <iframe
            width="100%"
            height="500"
            src="https://www.youtube.com/embed/${id}"
            allowfullscreen>
        </iframe>
    `;
}

const selectedGroupId =
    <?= (int)($material['question_group_id'] ?? 0) ?>;

const selectedMaterialId =
    <?= (int)($material['question_material_id'] ?? 0) ?>;

document
.getElementById('questionGroup')
.addEventListener('change', async function()
{
    const groupId = this.value;

    const materialSelect =
        document.getElementById('questionMaterial');

    materialSelect.innerHTML =
        '<option value="">Loading...</option>';

    if (!groupId)
    {
        materialSelect.innerHTML =
            '<option value="">Select Question Material</option>';

        return;
    }

    const response =
        await fetch(
            '/admin/materials/question-materials/' +
            groupId
        );

    const materials =
        await response.json();

    materialSelect.innerHTML =
        '<option value="">Select Question Material</option>';

    materials.forEach(material => {

        materialSelect.innerHTML += `
            <option
                value="${material.id}"
                ${material.id == selectedMaterialId ? 'selected' : ''}
            >
                ${material.title}
            </option>
        `;

    });

});


document
.getElementById('questionMaterial')
.addEventListener('change', async function()
{
    const materialId = this.value;

    const preview =
        document.getElementById('questionPreview');

    if (!materialId)
    {
        preview.innerHTML = `
            <div class="empty-state">
                <h3>0 Questions Available</h3>
                <p>Select a question material first.</p>
            </div>
        `;

        return;
    }

    const response =
        await fetch(
            '/admin/materials/questions-by-material/' +
            materialId
        );

    const questions =
        await response.json();

    if (questions.length === 0)
    {
        preview.innerHTML = `
            <div class="empty-state">
                <h3>0 Questions Available</h3>
                <p>No questions found.</p>
            </div>
        `;

        return;
    }

    let html = `
        <h3 style="margin-bottom:15px;">
            Questions Available (${questions.length})
        </h3>

        <div>
    `;

    questions.forEach((question, index) => {

        html += `
            <div
                style="
                    padding:10px;
                    border:1px solid #e5e7eb;
                    border-radius:8px;
                    margin-bottom:10px;
                    text-align:left;
                "
            >
                <strong>${index + 1}.</strong>
                ${question.question_text}
            </div>
        `;

    });

    html += '</div>';

    preview.innerHTML = html;
});

let explanationEditor = null;

window.addEventListener('DOMContentLoaded', () => {

    ClassicEditor
        .create(
            document.querySelector('#explanationEditor')
        )
        .then(editor => {

            explanationEditor = editor;

            console.log('CKEDITOR READY');

        })
        .catch(error => {

            console.error(error);

        });

});

function openExplanationModal()
{
    document
        .getElementById('explanationModal')
        .classList
        .add('show');

    if (explanationEditor) {

        explanationEditor.setData(
            document.getElementById('explanationHidden').value || ''
        );
    }
}

function closeExplanationModal()
{
    document
        .getElementById('explanationModal')
        .classList
        .remove('show');
}

function saveExplanation()
{
    if (!explanationEditor) return;

    const content =
        explanationEditor.getData();

    document
        .getElementById('explanationHidden')
        .value = content;

    document
        .getElementById('explanationPreview')
        .innerHTML =
        content || '<em>No explanation yet</em>';

    closeExplanationModal();
}

window.addEventListener('load', async () => {

    if(selectedGroupId)
    {
        const groupSelect =
            document.getElementById('questionGroup');

        groupSelect.value =
            selectedGroupId;

        groupSelect.dispatchEvent(
            new Event('change')
        );

        setTimeout(() => {

            if(selectedMaterialId)
            {
                document
                    .getElementById('questionMaterial')
                    .value =
                    selectedMaterialId;

                document
                    .getElementById('questionMaterial')
                    .dispatchEvent(
                        new Event('change')
                    );
            }

        }, 300);
    }

});

<?php if (!empty($video['video_url'])): ?>

window.addEventListener(
    'load',
    loadYoutubePreview
);


<?php endif; ?>

</script>

<?= $this->endSection() ?>
