<section class="content-introduction">
    <div>
        <h1>Introduction</h1>
        <p>Universities provide a variety of welfare and support services to assist students in their academic,
            financial, physical, and mental well-being. However, these services are often distributed across multiple
            departments, leading to inefficiencies, delays, and limited accessibility. Our system is capable of
            integrating all student support services, including scholarships, health services, and a resource bank, into
            a unified online platform, enhancing efficiency, accessibility, and administration.</p>
        <ul>
            <li>Resource 1</li>
            <li>Resource 2</li>
            <li>Resource 3</li>
        </ul>
    </div>
</section>
<section class="content">
    <?php
    session_start();

    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
        ?>
        <p>Please <a class="special-a" href="student/login">log in</a> to apply for resources</p>
        <?php
    } else { ?>
        <p>Please apply</p>
        <?php
    }
    ?>
</section>
