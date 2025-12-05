<?php
defined('BASEPATH') or exit('No direct script access allowed');

function cek_session_admin()
{
  $ci = &get_instance();
  $session = $ci->session->userdata('level');
  if ($session == '') {
    redirect(base_url());
  }
}

function tgl_indo($tgl)
{
  $tanggal = substr($tgl, 8, 2);
  $bulan = getBulan(substr($tgl, 5, 2));
  $tahun = substr($tgl, 0, 4);
  return $tanggal . ' ' . $bulan . ' ' . $tahun;
}

function tgl_indoo($tgl)
{
  $bulan = getBulan(substr($tgl, 0, 2));
  $tahun = substr($tgl, 3, 4);
  return $bulan . ' ' . $tahun;
}

function tgl_slash($tgl)
{
  $tanggal = substr($tgl, 8, 2);
  $bulan = substr($tgl, 5, 2);
  $tahun = substr($tgl, 0, 4);
  return $tanggal . '/' . $bulan . '/' . $tahun;
}

function tgl_grafik($tgl)
{
  $tanggal = substr($tgl, 8, 2);
  $bulan = getBulan(substr($tgl, 5, 2));
  $tahun = substr($tgl, 0, 4);
  return $tanggal . '_' . $bulan;
}

function tgl_standard($tgl)
{
  $tanggal = substr($tgl, 0, 2);
  $bulan = substr($tgl, 3, 2);
  $tahun = substr($tgl, 6, 4);
  return $tahun . '-' . $bulan . '-' . $tanggal;
}

function seo_title($s)
{
  $c = array(' ');
  $d = array('-', '/', '\\', ',', '.', '#', ':', ';', '\'', '"', '[', ']', '{', '}', ')', '(', '|', '`', '~', '!', '@', '%', '$', '^', '&', '*', '=', '?', '+', '–');
  $s = str_replace($d, '', $s);
  $s = strtolower(str_replace($c, '-', $s));
  return $s;
}

function hari_ini($w)
{
  $seminggu = array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu");
  return $seminggu[$w];
}

function rupiah($total)
{
  if (!is_numeric($total)) {
    return 0;
  }
  return number_format($total, 0);
}

function getBulan($bln)
{
  $data = [
    1 => "Januari",
    2 => "Februari",
    3 => "Maret",
    4 => "April",
    5 => "Mei",
    6 => "Juni",
    7 => "Juli",
    8 => "Agustus",
    9 => "September",
    10 => "Oktober",
    11 => "November",
    12 => "Desember"
  ];
  return isset($data[intval($bln)]) ? $data[intval($bln)] : '';
}

function cek_terakhir($datetime)
{
  $today = time();
  $createdday = strtotime($datetime);
  $datediff = abs($today - $createdday);

  $years = floor($datediff / (365 * 24 * 60 * 60));
  $months = floor(($datediff - $years * 365 * 24 * 60 * 60) / (30 * 24 * 60 * 60));
  $days = floor(($datediff - $years * 365 * 24 * 60 * 60 - $months * 30 * 24 * 60 * 60) / (24 * 60 * 60));
  $hours = floor($datediff / 3600);
  $minutes = floor($datediff / 60);
  $seconds = $datediff;

  if ($years > 0) return $years . " Tahun";
  if ($months > 0) return $months . " Bulan";
  if ($days > 0) return $days . " Hari";
  if ($hours > 0) return $hours . " Jam";
  if ($minutes > 0) return $minutes . " Menit";
  return $seconds . " Detik";
}


/* ================================
   CLASS RSS — Constructor Updated
   ================================ */

class rss
{
  var $feed;

  function __construct($feed) // FIXED constructor
  {
    $this->feed = $feed;
  }

  function parse()
  {
    $rss = @simplexml_load_file($this->feed); // prevent warning

    if (!$rss) {
      return ['<li>Error mengambil RSS feed.</li>'];
    }

    $rss_split = [];

    foreach ($rss->channel->item as $item) {
      $title = (string) $item->title;
      $link = (string) $item->link;
      $description = (string) $item->description;

      $rss_split[] = '
                <li style="padding: 0px 0;" class="item">
                  <div class="product-img">
                    <img class="img-circle img-thumbnail" src="http://localhost/lokomedia_ci/asset/admin/dist/img/users.gif" alt="Product Image">
                  </div>
                  <div class="product-info">
                    <a target="_BLANK" href="' . $link . '" class="product-title">' . $title . '
                      <span class="label label-warning pull-right">124 Kali</span></a>
                        <span class="product-description">' . $description . '</span>
                  </div>
                </li>';
    }
    return $rss_split;
  }

  function display($numrows, $head)
  {
    $rss_split = $this->parse();
    $i = 0;

    $rss_data = '
        <div class="box box-warning">
            <div class="box-header with-border">
            <i class="fa fa-users"></i>
              <h3 class="box-title">' . $head . '</h3>
                <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
              </div>
            </div>

            <div class="box-body">
              <ul class="products-list product-list-in-box">';

    while ($i < $numrows && isset($rss_split[$i])) {
      $rss_data .= $rss_split[$i];
      $i++;
    }

    $rss_data .= '</ul></div>
            <div class="box-footer text-center">
                <a href="https://members.phpmu.com/forum" class="uppercase">View All Topic</a>
            </div></div>';

    return $rss_data;
  }
}


/* ================================
   Fungsi Terbilang
   ================================ */

function terbilang($x)
{
  $abil = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");

  if ($x < 12)
    return " " . $abil[$x];
  elseif ($x < 20)
    return terbilang($x - 10) . " Belas";
  elseif ($x < 100)
    return terbilang($x / 10) . " Puluh" . terbilang($x % 10);
  elseif ($x < 200)
    return " Seratus" . terbilang($x - 100);
  elseif ($x < 1000)
    return terbilang($x / 100) . " Ratus" . terbilang($x % 100);
  elseif ($x < 2000)
    return " Seribu" . terbilang($x - 1000);
  elseif ($x < 1000000)
    return terbilang($x / 1000) . " Ribu" . terbilang($x % 1000);
  elseif ($x < 1000000000)
    return terbilang($x / 1000000) . " Juta" . terbilang($x % 1000000);
}
