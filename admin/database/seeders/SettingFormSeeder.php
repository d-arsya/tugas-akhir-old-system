<?php

namespace Database\Seeders;

use App\Models\SettingForm;
use Illuminate\Database\Seeder;

class SettingFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Personal data
        SettingForm::insert([
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Nama Lengkap (sesuai akta)',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Nama Panggilan',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'combo box',
                'helper' => 'Islam, Kristen, Katolik, Hindu, Buddha, Konghucu',
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Agama',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'radio button',
                'helper' => 'Laki-laki, Perempuan',
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Jenis Kelamin',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Tempat Lahir',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'datepicker',
                'helper' => null,
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Tanggal Lahir',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'radio button',
                'helper' => 'WNI, WNA',
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Kewarganegaraan atau Kartu Keluarga',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'radio button',
                'helper' => 'Orang Tua, Wali',
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Tinggal Bersama',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'input number',
                'helper' => '1, 2, 3, atau 4',
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Anak ke',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'combo box',
                'helper' => 'Ayah & Ibu, Yatim Piatu, Yatim',
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Keadaan',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'combo box',
                'helper' => 'Anak Kandung, Anak Tiri, Anak Asuh/Angkat',
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Status dalam keluarga',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Nomor HP yang bisa dihubungi',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'address group',
                'helper' => 'Provinsi, Kabupaten, Kecamatan, Kelurahan, Jalan, RT, RW, Dusun',
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Alamat',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'NISN (Nomor Induk Siswa Nasional)',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'NIK (Nomor Induk Kependudukan)',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'No. Rekening Solo Pintar (Jika menerima)',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 0,
                'admin_required' => 0
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'No. Kartu Indonesia Pintar (Jika Menerima)',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 0,
                'admin_required' => 0
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Nomor Ijazah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Nama Sekolah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Telepon Sekolah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'location group',
                'helper' => 'Provinsi, Kabupaten, Kecamatan, Kelurahan, Jalan, Dusun, Kode Pos',
                'group' => 'personal data',
                'sub_group' => null,
                'default' => 'Alamat Sekolah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
        ]);

        //Identity data
        SettingForm::insert([
            [
                'type' => 'accordion label',
                'helper' => null,
                'group' => 'identity data',
                'sub_group' => 'data kesehatan kamu',
                'default' => 'Data Kesehatan Kamu',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => 'Tinggi dan berat badan pendaftar',
                'group' => 'identity data',
                'sub_group' => 'data kesehatan kamu',
                'default' => 'Berat dan Tinggi Badan',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'combo box',
                'helper' => 'A, B, AB, O',
                'group' => 'identity data',
                'sub_group' => 'data kesehatan kamu',
                'default' => 'Golongan Darah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'radio button',
                'helper' => 'Normal, Berkacamata',
                'group' => 'identity data',
                'sub_group' => 'data kesehatan kamu',
                'default' => 'Kondisi Penglihatan',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'radio button',
                'helper' => 'Normal, Kurang Peka Suara',
                'group' => 'identity data',
                'sub_group' => 'data kesehatan kamu',
                'default' => 'Kondisi Pendengaran',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'combo box',
                'helper' => 'Lengkap, Tidak Lengkap, Tidak Imunisasi',
                'group' => 'identity data',
                'sub_group' => 'data kesehatan kamu',
                'default' => 'Imunisasi yang Diberikan',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'identity data',
                'sub_group' => 'data kesehatan kamu',
                'default' => 'Riwayat Penyakit yang Pernah Diderita',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 0,
                'admin_required' => 0
            ],
            [
                'type' => 'accordion label',
                'helper' => null,
                'group' => 'identity data',
                'sub_group' => 'prestasi belajar yang pernah kamu raih',
                'default' => 'Prestasi Belajar Yang Pernah Kamu Raih',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'identity data',
                'sub_group' => 'prestasi belajar yang pernah kamu raih',
                'default' => null,
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'accordion label',
                'helper' => null,
                'group' => 'identity data',
                'sub_group' => 'prestasi dinniyah',
                'default' => 'Prestasi Dinniyah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'radio button',
                'helper' => 'Jilid, Al-Quran',
                'group' => 'identity data',
                'sub_group' => 'prestasi dinniyah',
                'default' => 'Membaca',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'identity data',
                'sub_group' => 'prestasi dinniyah',
                'default' => 'Menghafal Al-Quran',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'accordion label',
                'helper' => null,
                'group' => 'identity data',
                'sub_group' => 'bakat menonjol lain beserta prestasi',
                'default' => 'Bakat Menonjol Lain Beserta Prestasi',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'identity data',
                'sub_group' => 'bakat menonjol lain beserta prestasi',
                'default' => null,
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
        ]);

        // Family data
        SettingForm::insert([
            [
                'type' => 'accordion label',
                'helper' => null,
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Ayah Kandung & Ibu Kandung',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Nama Lengkap Ayah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'combo box',
                'helper' => 'Islam, Kristen, Katolik, Hindu, Buddha, Konghucu',
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Agama Ayah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Kewarganegaraan Ayah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'combo box',
                'helper' => 'Tidak Sekolah, SD, SMP, SMA, Diploma, S1, S2, S3',
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Pendidikan Terakhir Ayah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Nomor Telepon Ayah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Nomor Whatsapp Ayah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Pekerjaan atau Profesi Ayah',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Nama Lengkap Ibu',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'combo box',
                'helper' => 'Islam, Kristen, Katolik, Hindu, Buddha, Konghucu',
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Agama Ibu',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Kewarganegaraan Ibu',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'combo box',
                'helper' => 'Tidak Sekolah, SD, SMP, SMA, Diploma, S1, S2, S3',
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Pendidikan Terakhir Ibu',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Nomor Telepon Ibu',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Nomor Whatsapp Ibu',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'family data',
                'sub_group' => 'ayah kandung & ibu kandung',
                'default' => 'Pekerjaan atau Profesi Ibu',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'accordion label',
                'helper' => null,
                'group' => 'family data',
                'sub_group' => 'alamat orang tua',
                'default' => 'Alamat Orang Tua',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'address group',
                'helper' => 'Provinsi, Kabupaten, Kecamatan, Kelurahan, Jalan, RT, RW, Dusun',
                'group' => 'family data',
                'sub_group' => 'alamat orang tua',
                'default' => 'Alamat Tempat Tinggal Orang Tua',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
        ]);

        //Guardian data
        SettingForm::insert([
            [
                'type' => 'accordion label',
                'helper' => null,
                'group' => 'guardian data',
                'sub_group' => 'identitas wali',
                'default' => 'Identitas Wali',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'guardian data',
                'sub_group' => 'identitas wali',
                'default' => 'Nama Lengkap Wali',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'combo box',
                'helper' => 'Islam, Kristen, Katolik, Hindu, Buddha, Konghucu',
                'group' => 'guardian data',
                'sub_group' => 'identitas wali',
                'default' => 'Agama Wali',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'guardian data',
                'sub_group' => 'identitas wali',
                'default' => 'Kewarganegaraan Wali',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'combo box',
                'helper' => 'Tidak Sekolah, SD, SMP, SMA, Diploma, S1, S2, S3',
                'group' => 'guardian data',
                'sub_group' => 'identitas wali',
                'default' => 'Pendidikan Terakhir Wali',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'guardian data',
                'sub_group' => 'identitas wali',
                'default' => 'Nomor Telepon Wali',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'input number',
                'helper' => null,
                'group' => 'guardian data',
                'sub_group' => 'identitas wali',
                'default' => 'Nomor WhatsApp Wali',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'basic input',
                'helper' => null,
                'group' => 'guardian data',
                'sub_group' => 'identitas wali',
                'default' => 'Pekerjaan atau Profesi Wali',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'accordion label',
                'helper' => null,
                'group' => 'guardian data',
                'sub_group' => 'alamat wali',
                'default' => 'Alamat Wali',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'address group',
                'helper' => 'Provinsi, Kabupaten, Kecamatan, Kelurahan, Jalan, RT, RW, Dusun',
                'group' => 'guardian data',
                'sub_group' => 'alamat wali',
                'default' => null,
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
        ]);

        // Attachment data
        SettingForm::insert([
            [
                'type' => 'upload',
                'helper' => null,
                'group' => 'attachment data',
                'sub_group' => null,
                'default' => 'Ijazah / SHUS / M (Surat Hasil US)',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'upload',
                'helper' => null,
                'group' => 'attachment data',
                'sub_group' => null,
                'default' => 'Pas photo 3 x 4 cm',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'upload',
                'helper' => null,
                'group' => 'attachment data',
                'sub_group' => null,
                'default' => 'Kartu keluarga (KK)',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'upload',
                'helper' => null,
                'group' => 'attachment data',
                'sub_group' => null,
                'default' => 'KSP (Jika Menerima)',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'upload',
                'helper' => null,
                'group' => 'attachment data',
                'sub_group' => null,
                'default' => 'KIP (Jika Menerima)',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'upload',
                'helper' => null,
                'group' => 'attachment data',
                'sub_group' => null,
                'default' => 'Nilai Raport',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
            [
                'type' => 'upload',
                'helper' => null,
                'group' => 'attachment data',
                'sub_group' => null,
                'default' => 'Akta Kelahiran',
                'custom_name' => null,
                'status' => 1,
                'visibility' => 1,
                'registrant_required' => 1,
                'admin_required' => 1
            ],
        ]);
    }
}
