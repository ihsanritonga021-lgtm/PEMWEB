<?php
?>
<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="card-title mb-3">About Me</h2>

        <div class="accordion" id="aboutAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingHobby">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHobby" aria-expanded="true" aria-controls="collapseHobby">
                        Hobby
                    </button>
                </h2>
                <div id="collapseHobby" class="accordion-collapse collapse show" aria-labelledby="headingHobby" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        Listening to music, learning new technologies, and building small projects.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingFood">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFood" aria-expanded="false" aria-controls="collapseFood">
                        Favorite Menu
                    </button>
                </h2>
                <div id="collapseFood" class="accordion-collapse collapse" aria-labelledby="headingFood" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        Favorite food: Nasi Goreng. Favorite drink: Iced Tea.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOrg">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOrg" aria-expanded="false" aria-controls="collapseOrg">
                        Organizational Experience
                    </button>
                </h2>
                <div id="collapseOrg" class="accordion-collapse collapse" aria-labelledby="headingOrg" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        Experience in student organizations and volunteering activities.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

