<section class="content-introduction">
    <div>
        <h1>University Medical & Wellbeing Centre</h1>
        <p>Your health and well-being are our top priorities. Nexora offers a seamless way for students to book
            appointments with university medical professionals and counselors. Do not hesitate to reach out if you need
            medical attention or mental health support.</p>
        <ul>
            <li><strong>Medical Channeling:</strong> Book consultations with the university doctors for physical
                ailments, checkups, and medical certificates.
            </li>
            <li><strong>Counselling:</strong> Schedule confidential sessions with our certified university counselors
                for stress, anxiety, or personal guidance.
            </li>
        </ul>
    </div>
</section>
<section class="content">
    <div>
        <h1>Medical Channeling</h1>
        <p>The University Medical Center provides primary healthcare services to all registered students. You can book
            an appointment with our resident doctors during working hours.</p>
        <p><strong>Available Times:</strong> Monday - Friday (8:00 AM - 4:00 PM)</p>
    </div>
</section>
<section class="content">
    <div>
        <h1>Counselling Services</h1>
        <p>University life can be overwhelming. Our mental health professionals are here to provide a safe,
            non-judgmental, and strictly confidential space for you to discuss your challenges.</p>
        <p><strong>Available Times:</strong> Monday, Wednesday, Friday (9:00 AM - 3:00 PM)</p>
    </div>
</section>

<section class="content">
    <div>
        <h1>Working Hours</h1>

        <table>
            <tr>
                <th>Days</th>
                <th>Time</th>
            </tr>

            <tr>
                <td>Monday - Friday</td>
                <td>8.00 AM - 4.00 PM</td>
            </tr>

            <tr>
                <td>Saturday</td>
                <td>9.00 AM - 12.00 PM</td>
            </tr>

            <tr>
                <td>Sunday</td>
                <td>Closed</td>
            </tr>
        </table>
    </div>
</section>
<section class="content">
    <div>
        <h1>Book an Appointment</h1>
        <?php
        session_start();
        if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
            ?>
            <a href="student/login" class="btn-submit">Apply Now</a>
            <?php
        } else { ?>
            <a href="student/health_request" class="btn-submit">Apply Now</a>
            <?php
        }
        ?>
    </div>
</section>


<section class="content">
    <div>
        <h1>Emergency Contact</h1>

        <p><strong>Phone:</strong> +94 11 258 1835</p>
        <p><strong>Email:</strong> health@nexora.edu</p>
    </div>
</section>

<section class="content">
    <div>
        <h1>Frequently Asked Questions</h1>
        <p><strong>Who can use these services?</strong><br>
            All registered university students.</p>
        <p><strong>Do I need to log in?</strong><br>
            Yes. Login is required to book appointments.</p>
    </div>
</section>

