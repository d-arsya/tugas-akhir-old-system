<div class="tbr_version_item">
    <div class="tbr_timeline">
        <div class="tbr_number tbr_weight-semi-bold">21</div>
    </div>
    <div class="tbr_version_card">
        <div class="tbr_version_card__header" data-toggle="collapse" data-target="#v1_4_0" aria-expanded="false">
            <div class="tbr_version_number tbr_weight-bold">
                <span>Version</span>
                <span>1.4.0</span>
            </div>
            <div class="tbr_published tbr_weight-light tbr_text-grey text-right">
                <span class="d-inline-block d-md-none">24 Des 21</span>
                <span class="d-none d-md-inline-block">24 Desember 2021</span>
            </div>
            <div class="tbr_acc_icon">
                <svg xmlns="http://www.w3.org/2000/svg" id="Group_7648" data-name="Group 7648" width="24" height="24" viewBox="0 0 24 24">
                    <path id="Path_1055" data-name="Path 1055" d="M0,0H24V24H0Z" fill="none" fill-rule="evenodd"/>
                    <rect id="Rectangle_3289" data-name="Rectangle 3289" width="2" height="14" rx="1" transform="translate(11 5)" fill="#777" opacity="0.3"/>
                    <path id="Path_1056" data-name="Path 1056" d="M6.707-18.707a1,1,0,0,0-1.414,0,1,1,0,0,0,0,1.414l6,6a1,1,0,0,0,1.383.03l6-5.5a1,1,0,0,0,.062-1.413,1,1,0,0,0-1.413-.062L12.03-13.384Z" transform="translate(0 30)" fill="#777"/>
                </svg>
            </div>
        </div>
        <div id="v1_4_0" class="collapse" data-parent="#accVersion">
            <div class="tbr_version_card__body">
                <div class="my-2">New Features :</div>
                <ul>
                    <li>Menambahkan module <code class="tbr_code_success">laporan</code></li>
                </ul>
                <div class="my-2">Fixed :</div>
                <ul>
                    <li>Update <code class="tbr_code_danger">database</code></li>
                    <li>menambahkan logic pada <code class="tbr_code_primary">tahun ajaran</code> naik kelas dan tinggal kelas</li>
                    <li>Menambahkan logic saat membuat <code class="tbr_code_warning">transaksi</code></li>
                    <li>Merubah logic <code class="tbr_code_warning">nisp</code></li>
                    <li>Menambahkan logic <code class="tbr_code_warning">tagihan</code> sudah melebihi jatuh tempo</li>
                </ul>
                <div class="my-2">Files Updated :</div>
                <ul>
                    <li>app/Console/Commands/<code class="tbr_code_warning">CheckInvoiceDueDate.php</code></li>
                    <li>app/Console/<code class="tbr_code_warning">Kernel.php</code></li>
                    <li>app/Exports/<code class="tbr_code_warning">ArrearReportExport.php</code></li>
                    <li>app/Exports/<code class="tbr_code_warning">DetailReportExport.php</code></li>
                    <li>app/Exports/<code class="tbr_code_warning">RecapReportExport.php</code></li>
                    <li>app/Helpers/<code class="tbr_code_warning">Helper.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">RegistrantController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">ReportController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">Student/AttachmentController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">StudentCapabilityController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">StudentController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">StudentInvoiceController.php</code></li>
                    <li>app/Http/Controllers/<code class="tbr_code_warning">StudentTransactionController.php</code></li>
                    <li>app/Http/<code class="tbr_code_warning">Kernel.php</code></li>
                    <li>app/Http/Middleware/<code class="tbr_code_warning">asAdmin.php</code></li>
                    <li>app/Http/Middleware/<code class="tbr_code_warning">asBendahara.php</code></li>
                    <li>app/Http/Requests/Register/<code class="tbr_code_warning">EmailRequest.php</code></li>
                    <li>app/Http/Requests/Student/<code class="tbr_code_warning">PersonalRequest.php</code></li>
                    <li>app/Http/Requests/Student/<code class="tbr_code_warning">UpdateRequest.php</code></li>
                    <li>app/Http/Services/<code class="tbr_code_warning">StudentInvoiceService.php</code></li>
                    <li>app/Http/Services/<code class="tbr_code_warning">StudentService.php</code></li>
                    <li>app/Http/Traits/<code class="tbr_code_warning">UUIDTraits.php</code></li>
                    <li>app/Imports/<code class="tbr_code_warning">RegistrantsImport.php</code></li>
                    <li>app/Imports/<code class="tbr_code_warning">StudentImport.php</code></li>
                    <li>app/Models/<code class="tbr_code_warning">Student.php</code></li>
                    <li>app/Models/<code class="tbr_code_warning">StudentGrade.php</code></li>
                    <li>app/Models/<code class="tbr_code_warning">StudentInvoice.php</code></li>
                    <li>app/Models/<code class="tbr_code_warning">StudentInvoiceTransaction.php</code></li>
                    <li>app/Models/<code class="tbr_code_warning">StudentTransaction.php</code></li>
                    <li>database/factories/<code class="tbr_code_danger">StudentFactory.php</code></li>
                    <li>database/factories/<code class="tbr_code_danger">StudentGradeFactory.php</code></li>
                    <li>database/migrations/<code class="tbr_code_danger">2021_10_25_122025_create_student_transactions_table.php</code></li>
                    <li>database/migrations/<code class="tbr_code_danger">2021_12_19_182430_update_student_invoices_table.php</code></li>
                    <li>database/migrations/<code class="tbr_code_danger">2021_12_20_110222_update_student_grades_table.php</code></li>
                    <li>database/migrations/<code class="tbr_code_danger">2021_12_21_160810_update_students_table.php</code></li>
                    <li>database/migrations/<code class="tbr_code_danger">2021_12_24_140923_update_table_transaction.php</code></li>
                    <li>database/migrations/<code class="tbr_code_danger">2021_12_24_151519_update_table_transaction_student_grade_id.php</code></li>
                    <li>database/seeders/<code class="tbr_code_danger">DatabaseSeeder.php</code></li>
                    <li>database/seeders/<code class="tbr_code_danger">StudentCapabilitySeeder.php</code></li>
                    <li>database/seeders/<code class="tbr_code_danger">StudentInvoiceSeeder.php</code></li>
                    <li>database/seeders/<code class="tbr_code_danger">StudentSeeder.php</code></li>
                    <li>database/seeders/<code class="tbr_code_danger">StudentTransactionSeeder.php</code></li>
                    <li>public/assets/css/<code class="tbr_code_warning">app.css</code></li>
                    <li>public/assets/css/<code class="tbr_code_warning">form.css</code></li>
                    <li>public/assets/css/<code class="tbr_code_warning">select2.css</code></li>
                    <li>public/assets/js/<code class="tbr_code_warning">registrant/save-data-to-session.js</code></li>
                    <li>public/assets/js/<code class="tbr_code_warning">report/arrear-datatable.js</code></li>
                    <li>public/assets/js/<code class="tbr_code_warning">report/arrear-filter.js</code></li>
                    <li>public/assets/js/<code class="tbr_code_warning">report/income-datatable.js</code></li>
                    <li>public/assets/js/<code class="tbr_code_warning">report/income-filter.js</code></li>
                    <li>public/assets/js/<code class="tbr_code_warning">report/recap-datatable.js</code></li>
                    <li>public/assets/js/<code class="tbr_code_warning">student-invoice/cancel-transaction.js</code></li>
                    <li>public/assets/svg/icons/<code class="tbr_code_warning">Laporan Pemasukkan.svg</code></li>
                    <li>public/assets/svg/icons/<code class="tbr_code_warning">Laporan Tunggakan.svg</code></li>
                    <li>public/assets/svg/icons/<code class="tbr_code_warning">data_cross.svg</code></li>
                    <li>public/assets/svg/icons/<code class="tbr_code_warning">data_note.svg</code></li>
                    <li>resources/views/academic-year/<code class="tbr_code_primary">edit.blade.php</code></li>
                    <li>resources/views/accountancy/<code class="tbr_code_primary">edit.blade.php</code></li>
                    <li>resources/views/alumni/partials/edit/data/<code class="tbr_code_primary">alumni.blade.php</code></li>
                    <li>resources/views/alumni/partials/edit/data/<code class="tbr_code_primary">family.blade.php</code></li>
                    <li>resources/views/alumni/partials/edit/data/<code class="tbr_code_primary">guardian.blade.php</code></li>
                    <li>resources/views/alumni/partials/edit/data/<code class="tbr_code_primary">identity.blade.php</code></li>
                    <li>resources/views/alumni/partials/edit/data/<code class="tbr_code_primary">personal.blade.php</code></li>
                    <li>resources/views/alumni/partials/edit/<code class="tbr_code_primary">widget-info.blade.php</code></li>
                    <li>resources/views/auth/passwords/<code class="tbr_code_primary">create.blade.php</code></li>
                    <li>resources/views/coming-soon/<code class="tbr_code_primary">index.blade.php</code></li>
                    <li>resources/views/changelog/<code class="tbr_code_primary">index.blade.php</code></li>
                    <li>resources/views/changelog/versions<code class="tbr_code_primary">1-3-0.blade.php</code></li>
                    <li>resources/views/changelog/versions<code class="tbr_code_primary">1-3-1.blade.php</code></li>
                    <li>resources/views/changelog/versions<code class="tbr_code_primary">1-3-2.blade.php</code></li>
                    <li>resources/views/changelog/versions<code class="tbr_code_primary">1-3-3.blade.php</code></li>
                    <li>resources/views/changelog/versions<code class="tbr_code_primary">1-3-4.blade.php</code></li>
                    <li>resources/views/changelog/versions<code class="tbr_code_primary">1-3-5.blade.php</code></li>
                    <li>resources/views/changelog/versions<code class="tbr_code_primary">1-3-6.blade.php</code></li>
                    <li>resources/views/changelog/versions<code class="tbr_code_primary">1-4-0.blade.php</code></li>
                    <li>resources/views/dashboard/partials/<code class="tbr_code_primary">line-chart.blade.php</code></li>
                    <li>resources/views/dashboard/partials/<code class="tbr_code_primary">summary-widgets.blade.php</code></li>
                    <li>resources/views/download/<code class="tbr_code_primary">capability-download.blade.php</code></li>
                    <li>resources/views/download/<code class="tbr_code_primary">transaction-download.blade.php</code></li>
                    <li>resources/views/emails/<code class="tbr_code_primary">create-password.blade.php</code></li>
                    <li>resources/views/emails/<code class="tbr_code_primary">database-backup.blade.php</code></li>
                    <li>resources/views/emails/<code class="tbr_code_primary">reset-password.blade.php</code></li>
                    <li>resources/views/emails/<code class="tbr_code_primary">two-factor.blade.php</code></li>
                    <li>resources/views/export/<code class="tbr_code_primary">alumni-import-template.blade.php</code></li>
                    <li>resources/views/export/<code class="tbr_code_primary">arrear-report.blade.php</code></li>
                    <li>resources/views/export/<code class="tbr_code_primary">detail-report.blade.php</code></li>
                    <li>resources/views/export/<code class="tbr_code_primary">recap-report.blade.php</code></li>
                    <li>resources/views/export/<code class="tbr_code_primary">registrant-import-template.blade.php</code></li>
                    <li>resources/views/export/<code class="tbr_code_primary">student-import-template.blade.php</code></li>
                    <li>resources/views/grade/<code class="tbr_code_primary">edit-grade.blade.php</code></li>
                    <li>resources/views/layouts/<code class="tbr_code_primary">sidebar-left.blade.php</code></li>
                    <li>resources/views/level/<code class="tbr_code_primary">edit-grade.blade.php</code></li>
                    <li>resources/views/level/<code class="tbr_code_primary">edit-level.blade.php</code></li>
                    <li>resources/views/major/<code class="tbr_code_primary">edit.blade.php</code></li>
                    <li>resources/views/print/<code class="tbr_code_primary">alumni.blade.php</code></li>
                    <li>resources/views/print/<code class="tbr_code_primary">capability.blade.php</code></li>
                    <li>resources/views/print/<code class="tbr_code_primary">registrant.blade.php</code></li>
                    <li>resources/views/print/<code class="tbr_code_primary">student.blade.php</code></li>
                    <li>resources/views/print/<code class="tbr_code_primary">transaction.blade.php</code></li>
                    <li>resources/views/registrant/create/data/<code class="tbr_code_primary">family.blade.php</code></li>
                    <li>resources/views/registrant/create/data/<code class="tbr_code_primary">guardian.blade.php</code></li>
                    <li>resources/views/registrant/create/data/<code class="tbr_code_primary">identity.blade.php</code></li>
                    <li>resources/views/registrant/create/data/<code class="tbr_code_primary">personal.blade.php</code></li>
                    <li>resources/views/registrant/partials/<code class="tbr_code_primary">accepted-data-datatable.blade.php</code></li>
                    <li>resources/views/registrant/partials/edit/data/<code class="tbr_code_primary">account.blade.php</code></li>
                    <li>resources/views/registrant/partials/edit/data/<code class="tbr_code_primary">family.blade.php</code></li>
                    <li>resources/views/registrant/partials/edit/data/<code class="tbr_code_primary">guardian.blade.php</code></li>
                    <li>resources/views/registrant/partials/edit/data/<code class="tbr_code_primary">identity.blade.php</code></li>
                    <li>resources/views/registrant/partials/edit/data/<code class="tbr_code_primary">personal.blade.php</code></li>
                    <li>resources/views/registrant/partials/edit/modals/<code class="tbr_code_primary">data-validation.blade.php</code></li>
                    <li>resources/views/registrant/partials/edit/modals/<code class="tbr_code_primary">test-indent.blade.php</code></li>
                    <li>resources/views/registrant/partials/edit/modals/<code class="tbr_code_primary">test-regular.blade.php</code></li>
                    <li>resources/views/registrant/partials/edit/<code class="tbr_code_primary">widget-info.blade.php</code></li>
                    <li>resources/views/registrant/partials/edit/<code class="tbr_code_primary">widget-status.blade.php</code></li>
                    <li>resources/views/registrant/<code class="tbr_code_primary">registrant.blade.php</code></li>
                    <li>resources/views/<code class="tbr_code_primary">report/arrear.blade.php</code></li>
                    <li>resources/views/<code class="tbr_code_primary">report/income.blade.php</code></li>
                    <li>resources/views/<code class="tbr_code_primary">report/index.blade.php</code></li>
                    <li>resources/views/setting/<code class="tbr_code_primary">form.blade.php</code></li>
                    <li>resources/views/setting/<code class="tbr_code_primary">includes/card-accordion.blade.php</code></li>
                    <li>resources/views/setting/<code class="tbr_code_primary">my-profile.blade.php</code></li>
                    <li>resources/views/setting/<code class="tbr_code_primary">partials/email.blade.php</code></li>
                    <li>resources/views/setting/<code class="tbr_code_primary">school.blade.php</code></li>
                    <li>resources/views/student-capability/<code class="tbr_code_primary">capability-item.blade.php</code></li>
                    <li>resources/views/student-capability/<code class="tbr_code_primary">capability.blade.php</code></li>
                    <li>resources/views/student-capability/<code class="tbr_code_primary">partials/capability-item-page-header.blade.php</code></li>
                    <li>resources/views/student-capability/<code class="tbr_code_primary">partials/modal-change.blade.php</code></li>
                    <li>resources/views/student-capability/<code class="tbr_code_primary">student-capability.blade.php</code></li>
                    <li>resources/views/student-cost-term/<code class="tbr_code_primary">edit.blade.php</code></li>
                    <li>resources/views/student-cost-term/edit/<code class="tbr_code_primary">monthly.blade.php</code></li>
                    <li>resources/views/student-cost-term/edit/<code class="tbr_code_primary">once.blade.php</code></li>
                    <li>resources/views/student-cost-term/edit/<code class="tbr_code_primary">yearly.blade.php</code></li>
                    <li>resources/views/student-invoice/<code class="tbr_code_primary">create-transaction.blade.php</code></li>
                    <li>resources/views/student-invoice/<code class="tbr_code_primary">detail-bill.blade.php</code></li>
                    <li>resources/views/student-invoice/<code class="tbr_code_primary">detail-history.blade.php</code></li>
                    <li>resources/views/student-invoice/<code class="tbr_code_primary">detail.blade.php</code></li>
                    <li>resources/views/student-invoice/<code class="tbr_code_primary">index.blade.php</code></li>
                    <li>resources/views/student-invoice/partials/<code class="tbr_code_primary">bill.blade.php</code></li>
                    <li>resources/views/student-invoice/partials/<code class="tbr_code_primary">cancel.blade.php</code></li>
                    <li>resources/views/student-invoice/partials/<code class="tbr_code_primary">modal-cancel.blade.php</code></li>
                    <li>resources/views/student-transaction<code class="tbr_code_primary">detail.blade.php</code></li>
                    <li>resources/views/student-transaction/<code class="tbr_code_primary">index.blade.php</code></li>
                    <li>resources/views/student/create/data/<code class="tbr_code_primary">family.blade.php</code></li>
                    <li>resources/views/student/create/data/<code class="tbr_code_primary">guardian.blade.php</code></li>
                    <li>resources/views/student/create/data/<code class="tbr_code_primary">identity.blade.php</code></li>
                    <li>resources/views/student/create/data/<code class="tbr_code_primary">personal.blade.php</code></li>
                    <li>resources/views/student/partials/edit/data/<code class="tbr_code_primary">family.blade.php</code></li>
                    <li>resources/views/student/partials/edit/data/<code class="tbr_code_primary">guardian.blade.php</code></li>
                    <li>resources/views/student/partials/edit/data/<code class="tbr_code_primary">identity.blade.php</code></li>
                    <li>resources/views/student/partials/edit/data/<code class="tbr_code_primary">personal.blade.php</code></li>
                    <li>resources/views/student/partials/edit/<code class="tbr_code_primary">summary.blade.php</code></li>
                    <li>resources/views/student/partials/edit/<code class="tbr_code_primary">widget-info.blade.php</code></li>
                    <li>resources/views/student/partials/edit/<code class="tbr_code_primary">widget-note.blade.php</code></li>
                    <li>resources/views/student/partials/edit/<code class="tbr_code_primary">widget-status.blade.php</code></li>
                    <li>resources/views/student/partials/listing-student/<code class="tbr_code_primary">bulk-action.blade.php</code></li>
                    <li>resources/views/student/<code class="tbr_code_primary">student.blade.php</code></li>
                    <li>resources/views/user/backup/<code class="tbr_code_primary">edit.blade.php</code></li>
                    <li>resources/views/user/<code class="tbr_code_primary">edit.blade.php</code></li>
                    <li>resources/views/vendor/mail/html/<code class="tbr_code_primary">header.blade.php</code></li>
                    <li>routes/<code class="tbr_code_primary">web.php</code></li>
                </ul>
            </div>
        </div>
    </div>
</div>