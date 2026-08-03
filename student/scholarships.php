<section class="content-introduction">
    <div>
        <h1>Scholarships & Bursaries</h1>
        <p>The University of Colombo, Faculty of Science offers a range of scholarships and bursaries to support
            students in their academic journey. These financial assistance programmes are designed to help students
            from diverse backgrounds pursue their education without financial burden. Through Nexora, you can
            browse the available scholarships below, check your eligibility, and submit your application directly
            through our online portal &mdash; no need to visit multiple offices or send separate emails.</p>
        <ul>
            <li>Colombo Science Faculty Batch 1974 Scholarship</li>
            <li>CUFSAA Prof. V. Joseph Memorial Bursary</li>
            <li>CUFSAA-NA Honours Degree Bursaries</li>
        </ul>
    </div>
</section>
<section class="content">
    <div>
        <h1>Colombo Science Faculty Batch 1974 Scholarship</h1>
        <p>The Association of Colombo Science Faculty Batch &ndash; 1974 awards scholarships to first-year
            undergraduates of the Faculty of Science, University of Colombo. Now in its eleventh consecutive year,
            this scholarship reflects the Association&rsquo;s commitment to giving back to the university
            community. The Association was established in March 2016 by members who entered the Faculty of Natural
            Sciences of Colombo Campus in 1974, under the umbrella of the University of Sri Lanka.</p>
        <p>The scholarship provides <strong>Rs. 7,500 per month</strong> and continues until the selected
            undergraduates complete their first-degree programme, for a maximum of four years. The scholarship
            amount is reviewed every two years. One of the key objectives of the Association is to assist science
            undergraduates through financial assistance, mentoring, and lending support for future employment upon
            completion of studies.</p>
        <p><strong>Eligibility criteria:</strong></p>
        <ul>
            <li>Must be a first-year undergraduate of the Faculty of Science, University of Colombo</li>
            <li>Must be from a low-income family</li>
            <li>Must have entered the university in 2026</li>
        </ul>
        <p>Eligible students can submit their application directly through the Nexora portal using the
            &ldquo;Apply Now&rdquo; button below.</p>
    </div>
</section>
<section class="content">
    <div>
        <h1>CUFSAA Prof. V. Joseph Memorial Bursary</h1>
        <p>This bursary is generously offered by CUFSAA-NA (Colombo University Faculty of Science Alumni
            Association &ndash; North America) in memory of the late Prof. V. Joseph, a distinguished academic
            who dedicated his career to nurturing generations of science students at the University of Colombo.
            Through this bursary, CUFSAA-NA hopes to continue Professor Joseph&rsquo;s legacy of enabling
            students to reach success in life. CUFSAA-NA is a non-profit organisation of North America,
            exclusively for social, charitable, and educational purposes, consisting of Alumni of the Faculty of
            Science of the University of Colombo.</p>
        <p>The bursary provides approximately <strong>Rs. 10,000 per month</strong> to a selected student in an
            Honours Degree programme offered by the Department of Mathematics.</p>
        <p><strong>Eligible degree programmes:</strong></p>
        <ul>
            <li>Mathematics</li>
            <li>Applied Mathematics</li>
            <li>Computational Mathematics</li>
            <li>Mathematical Finance</li>
            <li>Finance and Insurance</li>
        </ul>
        <p>Interested students can apply directly through Nexora. The Department of Mathematics will review all
            applications along with the supplementary documents provided.</p>
    </div>
</section>
<section class="content">
    <div>
        <h1>CUFSAA-NA Honours Degree Bursaries</h1>
        <p>CUFSAA-NA (Colombo University Faculty of Science Alumni Association &ndash; North America) offers
            bursaries of approximately <strong>Rs. 9,000 per month</strong> for the academic year 2026 to
            <strong>36 students</strong> in the honours degree programmes of the Faculty of Science who require
            financial support. This is one of the largest bursary programmes available to science undergraduates,
            covering a wide range of disciplines across the faculty.</p>
        <p>CUFSAA-NA is a non-profit organisation of North America consisting of Alumni of the Faculty of
            Science, University of Colombo. The organisation is committed exclusively to social, charitable, and
            educational purposes, and has been instrumental in supporting students facing financial difficulties
            throughout their academic careers.</p>
        <p><strong>Eligibility criteria:</strong></p>
        <ul>
            <li>Must be currently enrolled in a 3rd or 4th year honours degree programme of the Faculty of
                Science</li>
            <li>Must demonstrate genuine financial need</li>
            <li>Must maintain satisfactory academic standing</li>
        </ul>
        <p>The Faculty reserves the right to validate all information provided and cancel the bursary if false
            information is supplied. All information provided will be kept confidential. Apply through Nexora
            using the button below.</p>
    </div>
</section>
<section class="content">
    <div>
        <h1>Apply for a Scholarship</h1>
        <?php
        if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
            ?>
            <a href="student/login" class="btn-submit">Apply Now</a>
            <?php
        } else { ?>
            <a href="student/scholarship_application" class="btn-submit">Apply Now</a>
            <?php
        }
        ?>
    </div>
</section>
