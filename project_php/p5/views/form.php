<form method="POST">
    <table border="0" cellpadding="10">

        <tr>
            <td>First Name</td>
            <td><input type="text" name="fname" required></td>
        </tr>
        <tr>
            <td>Middle Name</td>
            <td><input type="text" name="mname"></td>
        </tr>
        <tr>
            <td>Last Name</td>
            <td><input type="text" name="lname" required></td>
        </tr>
        <tr>
            <td>Age</td>
            <td><input type="number" name="age" min="1" required></td>
        </tr>
        <tr>
            <td>Gender</td>
            <td>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Address</td>
            <td><input type="text" name="address"></td>
        </tr>
        <tr>
            <td>Position</td>
            <td><input type="text" name="position"></td>
        </tr>
        <tr>
            <td>Salary</td>
            <td><input type="number" name="salary" step="0.01" required></td>
        </tr>
        <tr>
            <td></td>
            <td>
                <input type="submit" name="submit" value="Save">
                <input type="reset" value="Cancel">
            </td>
        </tr>

    </table>
</form>