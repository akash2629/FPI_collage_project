<?php
require_once __DIR__ . '/header.php';
?>

<div class="container-inner">
    <div class="wrap">
        <main class="main">
            <section class="notice">
                <h2>Notice Board</h2>
                <ul>
                    <li>একাডেমিক কাজ, প্রশাসনিক পরিপ্রেক্ষিতে ১৭তম সভার কার্যবিবরণী।</li>
                    <li>সংগঠিত বিজ্ঞপ্তি (নোটিস প্যানেল)</li>
                    <li>APP</li>
                    <li>Notice</li>
                </ul>
                <div class="news">News: Transfer Student List (2024-07-03)</div>
            </section>

            <section class="grid">
                <?php // cards are generated in header for brevity - keep simple array here 
                ?>
                <?php
                $cards = [
                    ['title' => 'Our Institute', 'items' => ['At a glance', 'Vice-Principal', 'Success and achievement']],
                    ['title' => 'Administrative Manpower', 'items' => ['Manpower', 'Teachers', 'Staffs']],
                    ['title' => 'Citizen Charter', 'items' => ['Citizen Charter', 'Focal Point', 'Monitoring Committee']],
                    ['title' => 'TEMIS', 'items' => ['New Employee Registration', 'Job Seeker Registration', 'New Registration']],
                    ['title' => 'Annual Work Plan', 'items' => ['Yearly Work Plan', 'Initiatives', 'Achievements']],
                    ['title' => 'Admission & Scholarship', 'items' => ['Admission Notice', 'Test Information', 'Test Result']],
                    ['title' => 'Job Placement Cell', 'items' => ['Industry-Institute Agreement', 'Job Fair', 'Job Info']],
                    ['title' => 'E-Tender', 'items' => ['Tender Circular/Notice', 'Annual purchase plan', 'Procurement Rules']],
                    ['title' => 'Right to Information', 'items' => ['Designated Officer', 'Form for obtaining information']]
                ];
                foreach ($cards as $c): ?>
                    <article class="card">
                        <div class="card-icon"></div>
                        <h3><?php echo $c['title']; ?></h3>
                        <ul>
                            <?php foreach ($c['items'] as $it): ?>
                                <li><?php echo $it; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </section>
        </main>

        <aside class="sidebar">
            <div class="staffs">
                <h3>Administration</h3>
                <div class="staff-card">
                    <div class="avatar1">
                        <img src="assets/Images/Chief_Adviser.jpg" alt="Chief_Adviser Avatar">
                    </div>
                    <div class="staff-info">
                        <div class="name">Dr. Yunus, Honourable Chief Adviser</div>
                        <div class="position">Chief_Adviser</div>
                    </div>
                </div>
                <div class="staff-card">
                    <div class="avatar2">
                        <img src="assets/Images/Education_Adviser.png" alt="Education_Adviser Avatar">
                    </div>
                    <div class="staff-info">
                        <div class="name">Professor Dr. Chowdhury Rafiqul Abrar</div>
                        <div class="position">Education_Adviser</div>

                    </div>
                </div>
                <div class="staff-card">
                    <div class="avatar3">
                        <img src="assets/Images/Director_General.png" alt="Director_General Avatar">
                    </div>
                    <div class="staff-info">
                        <div class="name">Shoaib Ahmad Khan</div>
                        <div class="position">Director_General</div>

                    </div>
                </div>
                <div class="staff-card">
                    <div class="avatar4">
                        <img src="assets/Images/Principal.png" alt="Principal Avatar">
                    </div>
                    <div class="staff-info">
                        <div class="name">Md. Rezaul Karim </div>
                        <div class="position">Principal</div>

                    </div>
                </div>
                <div class="staff-card">
                    <div class="avatar5">
                        <img src="assets/Images/Vice-Principal.png" alt="Vice-Principal Avatar">
                    </div>
                    <div class="staff-info">
                        <div class="name">Md. Mahmudun Nabi Shameem</div>
                        <div class="position">Vice_Principal</div>

                    </div>
                </div>
        </aside>

    </div>
</div>

<?php
require_once __DIR__ . '/footer.php';
?>