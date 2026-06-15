<?php
    function tgl_indo($tanggal_awal)
    {
        $tgl_pisah = explode("-",$tanggal_awal);
        $bulan = $tgl_pisah[1];
        if($bulan == 1)
        {
            $bulan_indo = "Januari";
        }
        else if($bulan == 2)
        {
            $bulan_indo = "Februari";
        }
        else if($bulan == 3)
        {
            $bulan_indo = "Maret";
        }
        else if($bulan == 4)
        {
            $bulan_indo = "April";
        }
        else if($bulan == 5)
        {
            $bulan_indo = "Mei";
        }
        else if($bulan == 6)
        {
            $bulan_indo = "Juni";
        }
        else if($bulan == 7)
        {
            $bulan_indo = "Juli";
        }
        else if($bulan == 8)
        {
            $bulan_indo = "Agustus";
        }
        else if($bulan == 9)
        {
            $bulan_indo = "September";
        }
        else if($bulan == 10)
        {
            $bulan_indo = "Oktober";
        }
        else if($bulan == 11)
        {
            $bulan_indo = "November";
        }
        else
        {
            $bulan_indo = "Desember";
        }

        $tanggal_indo = $tgl_pisah[2]." ".$bulan_indo." ".$tgl_pisah[0];

        return($tanggal_indo);
    }

    function hari_indo($hari)
    {
        if($hari == "Tue")
        {
            return("Selasa");
        }
        else if($hari == "Sun")
        {
            return("Ahad");
        }
        else if($hari == "Mon")
        {
            return("Senin");
        }
        else if($hari == "Wed")
        {
            return("Rabu");
        }
        else if($hari == "Thu")
        {
            return("Kamis");
        }
        else if($hari == "Fri")
        {
            return("Jumat");
        }
        else
        {
            return("Sabtu");
        }
    }

    
?>