@if(!$isVillageOperator)
            <div id="masterTabContent-agent" class="hidden space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-900">Manajemen Agent Desa (Microlearning &amp; LKE)</h3>
                            <p class="text-xs text-slate-500">Kelola akun <strong>Agent Desa</strong> (3 agent per desa binaan) yang bertugas mengerjakan Microlearning dan mengisi LKE Desa Cantik.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" onclick="openDescanAgentFormDrawer(true)" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-xs">
                                <i class="bi bi-person-plus-fill"></i>
                                <span>Tambah Agent</span>
                            </button>
                            <button type="button" onclick="document.getElementById('admMasterAccountDrawerAgent')?.classList.toggle('hidden')" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-shield-lock"></i>
                                <span>Akun Master BPS</span>
                            </button>
                            <button type="button" onclick="loadDescanVillageUsers()" class="px-3.5 py-2 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-xs font-bold text-[#1A75BB] cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-arrow-clockwise"></i>
                                <span>Muat Ulang</span>
                            </button>
                        </div>
                    </div>

                    <!-- Form Ubah Email & Password Master Admin BPS (Tersembunyi sampai tombol diklik) -->
                    <form id="admMasterAccountDrawerAgent" onsubmit="saveDescanMasterAccountForm(event)" class="hidden p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4 text-xs">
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

                    <!-- Form Tambah / Edit Akun Agent Desa (Tersembunyi sampai tombol Tambah atau Edit / Sandi diklik) -->
                    <form id="admAgtFormDrawer" onsubmit="saveDescanAgentUserForm(event)" class="hidden p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4 text-xs">
                        <input type="hidden" id="admAgtId" value="">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span id="admAgtFormTitle" class="font-black text-[#156EB6] text-sm">Tambah Akun Agent Desa Baru</span>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="resetDescanAgentUserForm()" class="px-3 py-1 rounded-lg bg-white border border-slate-300 text-slate-600 font-bold cursor-pointer">
                                    Reset Form
                                </button>
                                <button type="button" onclick="document.getElementById('admAgtFormDrawer')?.classList.add('hidden')" class="px-3 py-1 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold cursor-pointer">
                                    Tutup
                                </button>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Desa / Kelurahan Binaan</label>
                                <select id="admAgtDesa" onchange="onAdminAgentDesaChanged(this)" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold" required>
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
                                <input type="text" id="admAgtKecamatan" value="KODEOHA" readonly class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-slate-100 font-semibold text-slate-600">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nama Lengkap Agent</label>
                                <input type="text" id="admAgtName" placeholder="Contoh: Agent 1 Desa Kamisi" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold" required>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Email Login Agent</label>
                                <input type="email" id="admAgtEmail" placeholder="agen1.kamisi@descan.bps.go.id" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono" required>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Password <span id="admAgtPassHint" class="text-[10px] font-normal text-slate-500">(min. 6 karakter)</span></label>
                                <input type="password" id="admAgtPassword" placeholder="Masukkan password..." class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">No. HP / WhatsApp (Opsional)</label>
                                <input type="text" id="admAgtPhone" placeholder="0812xxxxxxxx" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-person-plus-fill"></i>
                                <span>Simpan Akun Agent</span>
                            </button>
                        </div>
                    </form>

                    <!-- Filter Desa & Daftar Akun Agent -->
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-1.5 text-xs" id="admAgentDesaFilterGroup">
                                <button type="button" onclick="setAdminAgentDesaFilter('all', this)" class="adm-agent-desa-pill px-3 py-1.5 rounded-full font-bold bg-[#1A75BB] text-white cursor-pointer">Semua Desa</button>
                                <button type="button" onclick="setAdminAgentDesaFilter('KAMISI', this)" class="adm-agent-desa-pill px-3 py-1.5 rounded-full font-bold bg-slate-100 text-slate-700 cursor-pointer">Kamisi</button>
                                <button type="button" onclick="setAdminAgentDesaFilter('KOROHA', this)" class="adm-agent-desa-pill px-3 py-1.5 rounded-full font-bold bg-slate-100 text-slate-700 cursor-pointer">Koroha</button>
                                <button type="button" onclick="setAdminAgentDesaFilter('MALA-MALA', this)" class="adm-agent-desa-pill px-3 py-1.5 rounded-full font-bold bg-slate-100 text-slate-700 cursor-pointer">Mala-Mala</button>
                                <button type="button" onclick="setAdminAgentDesaFilter('LAPOLU', this)" class="adm-agent-desa-pill px-3 py-1.5 rounded-full font-bold bg-slate-100 text-slate-700 cursor-pointer">Lapolu</button>
                                <button type="button" onclick="setAdminAgentDesaFilter('TANGGEAWO', this)" class="adm-agent-desa-pill px-3 py-1.5 rounded-full font-bold bg-slate-100 text-slate-700 cursor-pointer">Tanggeawo</button>
                                <button type="button" onclick="setAdminAgentDesaFilter('MATTIRO BULU', this)" class="adm-agent-desa-pill px-3 py-1.5 rounded-full font-bold bg-slate-100 text-slate-700 cursor-pointer">Mattiro Bulu</button>
                            </div>
                            <div class="flex items-center gap-2">
                                <span id="descanAgentsCountBadge" class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">0 Agent</span>
                                <input type="text" id="admAgentSearch" oninput="renderDescanAgentUsersTable()" placeholder="Cari nama atau email agent..." class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs w-full sm:w-56">
                            </div>
                        </div>

                        <div class="overflow-x-auto rounded-2xl border border-[#BFDBFE]">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-[#F1F6FA] text-slate-700 font-extrabold uppercase text-[10px] tracking-wider">
                                    <tr>
                                        <th class="px-4 py-3">Nama Agent</th>
                                        <th class="px-4 py-3">Email Login</th>
                                        <th class="px-4 py-3">Desa / Kelurahan</th>
                                        <th class="px-4 py-3">Kecamatan</th>
                                        <th class="px-4 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="descanAgentUsersBody" class="divide-y divide-slate-100 bg-white">
                                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Memuat daftar agent desa...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
@endif
