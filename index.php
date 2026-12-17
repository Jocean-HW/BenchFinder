<!DOCTYPE html>
<html> 
    <head>
        <title>
            Insert Page
        </title>
    </head>
    <body>
        <center>
            <h2>
                Input Bench
            </h2>
            <form action = "requestTest.php" method = "POST">

                name:
                <input name="name" required type="text"/>
                <br/><br/>

                latitude:
                <input name="latitude" required type="number" min="-180" max="180" step=".000001"/>

                longitude:
                <input name="longitude" required type="number" min="-180" max="180" step=".000001"/>

                <input type="submit" value="Submit"/>

            </form>
        </center>
    </body>

</html>