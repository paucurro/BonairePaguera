<?php

#[AllowDynamicProperties]
class Executor
{

    public static function doit($sql)
    {
        $con = Database::getCon();
        if (Core::$debug_sql) {
            print "<pre>" . $sql . "</pre>";
        }
        $result = $con->query($sql);
        if ($result === false) {
            error_log('SQL error: ' . $con->error . ' | ' . substr($sql, 0, 300));
        }
        return array($result, $con->insert_id);
    }
}

?>