<!DOCTYPE html>
<html>
    <head>
        <title>Tab Maker Alpha</title>
        <meta charset="UTF-8"/>
        <link rel="stylesheet" type="text/css" href="ressources/tindex-styles.css"/>
    </head>
    <body>
        <div id="header">
            <h1>Tab Maker Alpha</h1>
        </div>
        <div id="input">
            <form action="tab.php" method="post">
                <label id="ligne">Ligne</label>
                    
                    <input type="text" name="trnb"/>
                    <br/>
                <label id="colonne">Colonne</label>
                    
                    <input type="text" name="tdnb"/>
                    <br/>
                <label class="clrtab">La couleur table 1</label>
                    
                    <input type="color" name="tabcol1"/>
                    <br/>
                <label class="clrtab">La couleur table 2</label>
                    
                    <input type="color" name="tabcol2"/>
                    <br/>
                <input type="submit" value="Valider" id="valider"/>
            </form>
        </div>
    </body>
</html>