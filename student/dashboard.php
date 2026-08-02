<h1>dashboard <?php echo $_SESSION["full_name"] ?></h1>
<section>
    <div>
        <h1>Student Profile</h1>
    </div>
    <div>
        <p>Name of the student: <?php echo $_SESSION["full_name"] ?></p>
        <p>Email: <?php echo $_SESSION["email"] ?></p>
        <p>Registration Number: <?php echo $_SESSION["registration_no"] ?></p>
        <p>Faculty: <?php echo $_SESSION["faculty"] ?></p>
    </div>
</section>

<section>
    <div>
        <h1>Services</h1>
    </div>
    <div>
        <p>Name of the service: <?php echo $_SESSION["status"] ?></p>
        <p>Email: <?php echo $_SESSION["email"] ?></p>
        <p>YRegistration Number: <?php echo $_SESSION["registration_no"] ?></p>
        <p>Faculty: <?php echo $_SESSION["faculty"] ?></p>
    </div>
</section>