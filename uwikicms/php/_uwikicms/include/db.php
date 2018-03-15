<?php
/*
  UWiKiCMS is a lightweight web content management system.
  Copyright (C) 2005, 2006, 2007, 2009, 2013, 2015, 2016, 2017, 2018 Christian Mauduit <ufoot@ufoot.org>

  This program is free software; you can redistribute it and/or
  modify it under the terms of the GNU General Public License as
  published by the Free Software Foundation; either version 2 of
  the License, or (at your option) any later version.

  This program is distributed in the hope that it will be useful,
  but WITHOUT ANY WARRANTY; without even the implied warranty of
  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
  GNU General Public License for more details.

  You should have received a copy of the GNU General Public
  License along with this program; if not, write to the Free
  Software Foundation, Inc., 51 Franklin St, Fifth Floor, Boston,
  MA  02110-1301  USA
*/

class UWC_Db {
    var $conf=false;
    var $cnx=false;
    var $select_result=null;

    function UWC_Db(&$conf) {
        $this->conf=& $conf;
    }

    function connect() {
        $this->cnx=mysqli_connect($this->conf->dbhost,
                                  $this->conf->dbuser,
                                  $this->conf->dbpasswd,
                                  $this->conf->dbname)
                  or die("Unable to connect on MySQL server on \"".$this->conf->dbhost."\" : " . mysqli_connect_error());
    }

    function get_cnx() {
        if (! $this->cnx) {
            $this->connect();
        }
        return $this->cnx;
    }

    function query($query) {
        $result = mysqli_query($this->get_cnx(), $query)
                or die ("Unable to execute MySQL request \"".$query."\" : " . mysqli_error($this->get_cnx()));
    }

    function query_select($query) {
        if ($this->select_result) {
            $this->query_select_free();
        }
        $this->select_result = mysqli_query($this->get_cnx(), $query)
                             or die ("Unable to execute MySQL request \"".$query."\" : " . mysqli_error());
        return $this->select_result;
    }

    function query_select_num_rows($select_result=false) {
        if (! $select_result) {
            $select_result = $this->select_result;
        }
        if ($select_result) {
            $num_rows=mysqli_num_rows($select_result);
        } else {
            $num_rows=0;
        }

        return $num_rows;
    }

    function query_select_fetch_row($select_result=false) {
        if (! $select_result) {
            $select_result = $this->select_result;
        }
        if ($select_result) {
            $row = mysqli_fetch_array($select_result, MYSQLI_ASSOC);
        } else {
            $row = false;
        }

        return $row;
    }

    function query_select_free($select_result=false) {
        if (! $select_result) {
            $select_result = $this->select_result;
        }
        if ($select_result == $this->select_result) {
            $this->select_result=false;
        }
        if ($select_result) {
            mysqli_free_result($select_result);
        }
    }
}
?>
