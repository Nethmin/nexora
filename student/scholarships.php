<section class="content-introduction">
    <div>
        <h1>Introduction</h1>
        <p>Universities provide a variety of welfare and support services to assist students in their academic,
            financial, physical, and mental well-being. However, these services are often distributed across multiple
            departments, leading to inefficiencies, delays, and limited accessibility. Our system is capable of
            integrating all student support services, including scholarships, health services, and a resource bank, into
            a unified online platform, enhancing efficiency, accessibility, and administration.</p>
        <ul>
            <li>Schol 1</li>
            <li>Schol 2</li>
            <li>Schol 3</li>
        </ul>
    </div>
</section>
<section class="content">
    <div>
        <h1>Scholarship 1</h1>
        <p>Universities provide a variety of welfare and support services to assist students in their academic,
            financial, physical, and mental well-being. However, these services are often distributed across multiple
            departments, leading to inefficiencies, delays, and limited accessibility. Our system is capable of
            integrating all student support services, including scholarships, health services, and a resource bank, into
            a unified online platform, enhancing efficiency, accessibility, and administration.</p>
    </div>
</section>
<section class="content">
    <div>
        <h1>Scholarship 2</h1>
        <p>Universities provide a variety of welfare and support services to assist students in their academic,
            financial, physical, and mental well-being. However, these services are often distributed across multiple
            departments, leading to inefficiencies, delays, and limited accessibility. Our system is capable of
            integrating all student support services, including scholarships, health services, and a resource bank, into
            a unified online platform, enhancing efficiency, accessibility, and administration.</p>
    </div>
</section>
<section class="content">
    <div>
        <h1>Scholarship 3</h1>
        <p>Universities provide a variety of welfare and support services to assist students in their academic,
            financial, physical, and mental well-being. However, these services are often distributed across multiple
            departments, leading to inefficiencies, delays, and limited accessibility. Our system is capable of
            integrating all student support services, including scholarships, health services, and a resource bank, into
            a unified online platform, enhancing efficiency, accessibility, and administration.</p>
    </div>
</section>
<section class="content">
    <?php
    session_start();

    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
        ?>
        <div>
            <h1>Apply for a Scholarship</h1>
            <a href="student/login" class="btn-submit">Apply Now</a>
        </div>
        <?php
    } else { ?>
        <div>
            <h1>Apply for a Scholarship</h1>
            <a href="student/scholarship_application" class="btn-submit">Apply Now</a>
        </div>
        <?php
    }
    ?>
</section>
