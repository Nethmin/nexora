<section id="introduction" class="content-introduction">

    <div>
        <?php
        session_start();

        if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
            ?>
            <h1>Introduction</h1>
            <?php
        } else { ?>
            <h1>Hi <?php echo $_SESSION["registration_no"] ?>!</h1>  <!--todo replace with full name-->
            <?php
        }
        ?>
        <p>Universities provide a variety of welfare and support services to assist students in their academic,
            financial, physical, and mental well-being. However, these services are often distributed across multiple
            departments, leading to inefficiencies, delays, and limited accessibility. Our system is capable of
            integrating all student support services, including scholarships, health services, and a resource bank, into
            a unified online platform, enhancing efficiency, accessibility, and administration.</p>
    </div>
</section>
<section id="services" class="content">
    <div>
        <h1>Our Services</h1>
        <table>
            <tr>
                <td>
                    <a href="student/scholarships">
                        <section>
                            <img src="student/images/Gemini_Generated_Image_a3r3w9a3r3w9a3r3.png"
                                 alt="Financial Assistance">
                        </section>
                    </a>
                </td>
                <td>
                    <a href="student/health">
                        <section>
                            <img src="student/images/Gemini_Generated_Image_n21dmpn21dmpn21d.png"
                                 alt="Health & medical Support">
                        </section>
                    </a>
                </td>
                <td>
                    <a href="student/resources">
                        <section>
                            <img src="student/images/Gemini_Generated_Image_vd2bbsvd2bbsvd2b.png" alt="Resource Hub">
                        </section>
                    </a>

            </tr>
        </table>
    </div>
</section>
<section class="content">
    <div>
        <h1>Introduction</h1>
        <p>vfbfjvhbfbfkjhfjkbhf vfgbjhfkjhfkbnfkbfgnbfkjnfb fbjfbfnfkb fbfkbnfkf bfknfbnfkdv nhkjnkjghdhdf</p>
    </div>
</section>
