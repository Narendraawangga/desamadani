@if(!$isVillageOperator)
            <div id="masterTabContent-users" class="hidden space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-900">5. Manajemen Pengguna Desa (Operator DESCAN)</h3>
                            <p class="text-xs text-slate-500">Tambah akun operator desa baru, ubah profil/email, reset kata sandi, atau hapus akun desa binaan.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" onclick="document.getElementById('admUsrFormDrawer')?.classList.add('hidden'); document.getElementById('admMasterAccountDrawerUsers')?.classList.add('hidden'); document.getElementById('admCreateVillageDrawer')?.classList.toggle('hidden')" class="px-3.5 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 text-[#1A75BB] border border-sky-200 text-xs font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>+ Tambah Desa Baru</span>
                            </button>
                            <button type="button" onclick="document.getElementById('admCreateVillageDrawer')?.classList.add('hidden'); document.getElementById('admMasterAccountDrawerUsers')?.classList.add('hidden'); openDescanVillageUserFormDrawer(true)" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-xs">
                                <i class="bi bi-person-plus-fill"></i>
                                <span>Tambah Pengguna</span>
                            </button>
                            <button type="button" onclick="document.getElementById('admCreateVillageDrawer')?.classList.add('hidden'); document.getElementById('admUsrFormDrawer')?.classList.add('hidden'); document.getElementById('admMasterAccountDrawerUsers')?.classList.toggle('hidden')" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-shield-lock"></i>
                                <span>Akun Master BPS</span>
                            </button>
                            <button type="button" onclick="loadDescanVillageUsers()" class="px-3.5 py-2 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-xs font-bold text-[#1A75BB] cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-arrow-clockwise"></i>
                                <span>Muat Ulang</span>
                            </button>
                        </div>
                    </div>

                    <!-- Form Tambah Desa Binaan Baru (Template Publik + 3 Role Otomatis) -->
                    <form id="admCreateVillageDrawer" onsubmit="createDescanNewVillage(event)" class="hidden p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="font-extrabold text-sm text-[#156EB6]">Tambah Desa Binaan Baru (Auto Template + 3 Role + Publik)</span>
                                <p class="text-[11px] text-slate-600 mt-0.5">Otomatis menyiapkan halaman publik desa, template profil &amp; produk, serta akun Admin Desa dan 3 Agent Desa.</p>
                            </div>
                            <button type="button" onclick="document.getElementById('admCreateVillageDrawer')?.classList.add('hidden')" class="px-2.5 py-1 rounded-lg bg-white border border-slate-300 text-slate-600 font-bold cursor-pointer">Tutup</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nama Desa / Kelurahan</label>
                                <input type="text" id="admNewVillageName" required placeholder="Contoh: Desa Walasiho" oninput="prefillNewVillageEmails(this.value)" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kecamatan</label>
                                <input type="text" id="admNewVillageKec" required placeholder="Contoh: Wawo" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tahun Binaan</label>
                                <input type="number" id="admNewVillageYear" value="2027" min="2020" max="2035" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Sandi Bawaan Akun</label>
                                <input type="text" id="admNewVillagePassword" value="Descan2026!" minlength="6" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Email Admin Desa</label>
                                <input type="email" id="admNewVillageAdminEmail" oninput="this.dataset.edited='1'" placeholder="namadesa@gmail.com" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Email Agent 1</label>
                                <input type="email" id="admNewVillageAgent1Email" oninput="this.dataset.edited='1'" placeholder="namadesaagent1@gmail.com" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Email Agent 2</label>
                                <input type="email" id="admNewVillageAgent2Email" oninput="this.dataset.edited='1'" placeholder="namadesaagent2@gmail.com" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Email Agent 3</label>
                                <input type="email" id="admNewVillageAgent3Email" oninput="this.dataset.edited='1'" placeholder="namadesaagent3@gmail.com" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                            <div class="md:col-span-2 lg:col-span-4">
                                <label class="block font-bold text-slate-700 mb-1">Deskripsi Singkat Desa (Opsional)</label>
                                <input type="text" id="admNewVillageDesc" placeholder="Gambaran singkat potensi & profil desa..." class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <span id="admNewVillageStatus" class="text-[11px] font-bold text-slate-500"></span>
                            <button type="submit" id="admNewVillageSubmitBtn" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow-xs cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-check2-circle"></i>
                                <span>Buat Desa + Template + 3 Role</span>
                            </button>
                        </div>
                        <div id="admNewVillageResult" class="hidden p-3.5 rounded-xl bg-white border border-emerald-200 text-[11px] space-y-2"></div>
                    </form>

                    <!-- Form Ubah Email & Password Master Admin BPS (Tersembunyi sampai tombol diklik) -->
                    <form id="admMasterAccountDrawerUsers" onsubmit="saveDescanMasterAccountForm(event)" class="hidden p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="font-extrabold text-sm text-slate-900">Ubah Email &amp; Password Akun Master Admin</span>
                                <p class="text-[11px] text-slate-500 mt-0.5">Perbarui nama, email login, atau kata sandi akun Master Admin BPS yang sedang aktif.</p>
                            </div>
                            <span id="admMasterAccountStatus" class="text-[11px] font-bold text-emerald-700"></span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nama Akun</label>
                                <input type="text" id="admMasterName" value="{{ $displayUserName }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Email Login Master Admin</label>
                                <input type="email" id="admMasterEmail" value="{{ $displayUserEmail }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Password Saat Ini</label>
                                <input type="password" id="admMasterCurrentPass" placeholder="Isi jika ubah password" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Password Baru <span class="text-[10px] font-normal text-slate-400">(opsional)</span></label>
                                <input type="password" id="admMasterNewPass" placeholder="Min. 6 karakter" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Ulangi Password Baru</label>
                                <input type="password" id="admMasterConfirmPass" placeholder="Konfirmasi password" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold shadow-xs cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-shield-lock-fill"></i>
                                <span>Simpan Email &amp; Password Master Admin</span>
                            </button>
                        </div>
                    </form>

                    <form id="admUsrFormDrawer" onsubmit="saveDescanVillageUserForm(event)" class="hidden p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4 text-xs">
                        <input type="hidden" id="admUsrId" value="">
                        <div class="flex items-center justify-between">
                            <span id="admUsrFormTitle" class="font-extrabold text-sm text-[#1A75BB]">Tambah Akun Operator Desa Baru</span>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="resetDescanVillageUserForm()" class="px-3 py-1 rounded-lg bg-white border border-slate-300 text-slate-600 font-bold hover:bg-slate-50 cursor-pointer">
                                    Reset Form
                                </button>
                                <button type="button" onclick="document.getElementById('admUsrFormDrawer')?.classList.add('hidden')" class="px-3 py-1 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold cursor-pointer">
                                    Tutup
                                </button>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Desa / Kelurahan Binaan</label>
                                <select id="admUsrDesa" onchange="onAdminUserDesaChanged(this)" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold" required>
                                    <option value="KAMISI" data-kec="KODEOHA" data-slug="kamisi">Desa Kamisi (Kodeoha)</option>
                                    <option value="KOROHA" data-kec="KODEOHA" data-slug="koroha">Desa Koroha (Kodeoha)</option>
                                    <option value="MALA-MALA" data-kec="KODEOHA" data-slug="malamala">Kelurahan Mala-Mala (Kodeoha)</option>
                                    <option value="LAPOLU" data-kec="TIWU" data-slug="lapolu">Desa Lapolu (Tiwu)</option>
                                    <option value="TANGGEAWO" data-kec="TIWU" data-slug="tanggeawo">Desa Tanggeawo (Tiwu)</option>
                                    <option value="MATTIRO BULU" data-kec="TIWU" data-slug="mattirobulu">Desa Mattiro Bulu (Tiwu)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kecamatan</label>
                                <input type="text" id="admUsrKecamatan" value="KODEOHA" readonly class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-slate-100 font-semibold text-slate-600">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nama Operator Desa</label>
                                <input type="text" id="admUsrName" placeholder="Contoh: Operator Desa Kamisi" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold" required>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Email Login</label>
                                <input type="email" id="admUsrEmail" placeholder="admin.kamisi@descan.bps.go.id" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono" required>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Password <span id="admUsrPassHint" class="text-[10px] font-normal text-slate-500">(min. 6 karakter)</span></label>
                                <input type="password" id="admUsrPassword" placeholder="Masukkan password..." class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">No. HP / WhatsApp (Opsional)</label>
                                <input type="text" id="admUsrPhone" placeholder="0812xxxxxxxx" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" id="admUsrSubmitBtn" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-person-plus-fill"></i>
                                <span>Simpan Akun Desa</span>
                            </button>
                        </div>
                    </form>

                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h4 class="font-bold text-sm text-slate-800">Daftar Akun Operator Desa</h4>
                            <input type="text" id="admUsrSearch" oninput="renderDescanVillageUsersTable()" placeholder="Cari nama, email, atau desa..." class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs w-full sm:w-64">
                        </div>
                        <div class="overflow-x-auto rounded-2xl border border-[#BFDBFE]">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-[#F1F6FA] text-slate-700 font-extrabold uppercase text-[10px] tracking-wider">
                                    <tr>
                                        <th class="px-4 py-3">Nama Operator</th>
                                        <th class="px-4 py-3">Email Login</th>
                                        <th class="px-4 py-3">Desa / Kelurahan</th>
                                        <th class="px-4 py-3">Kecamatan</th>
                                        <th class="px-4 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="descanVillageUsersBody" class="divide-y divide-slate-100 bg-white">
                                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Memuat daftar pengguna desa...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if(!$isVillageOperator)
            <!-- =================================================================== -->
            <!-- MASTER ADMIN: 6B. MANAJEMEN AGENT DESA (3 AGENT PER DESA)           -->
            <!-- =================================================================== -->
@endif
