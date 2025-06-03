    <?php

    namespace App\Http\Controllers\Admin;

    use App\Http\Controllers\Controller;
    use App\Models\Perencanaan;
    use Illuminate\Http\Request;

    class AdminPerencanaanController extends Controller
    {
        public function index()
        {
            $perencanaans = Perencanaan::all();
            return view('layouts.admin.admin-daftar-perencanaan', compact('perencanaans'));
        }

        public function edit($id)
        {
            $perencanaan = Perencanaan::findOrFail($id);
            return view('layouts.admin.admin-edit-perencanaan', compact('perencanaan'));
        }

        public function update(Request $request, $id)
        {
            $perencanaan = Perencanaan::findOrFail($id);
            $fee = preg_replace('/[^0-9]/', '', $request->fee);

            $validated = $request->validate([
                'jobdesk' => 'required|array|min:1|max:5',
                'jobdesk.*' => 'required|string|in:IT Support,IT Operation,Full Stack Developer,Web Developer,Mobile Developer,Data Science,Data Analyst,System Analyst,UI/UX',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            if (empty($fee)) {
                $fee = null;
            }

            if ($fee > 1000000000) {
                return redirect()->back()->withErrors(['fee' => 'Fee melebihi batas maksimum Rp 1 Miliar'])->withInput();
            }

            $perencanaan->update([
                'jobdesk' => implode(', ', $validated['jobdesk']), // Store as JSON
                'tanggal_mulai' => $validated['start_date'],
                'tanggal_akhir' => $validated['end_date'],
                'fee' => $fee,
                'updated_at' => now(),
            ]);

            return redirect()->route('admin-daftar-perencanaan')->with('success', 'Perencanaan berhasil diperbarui');
        }

        public function destroy($id)
        {
            Perencanaan::destroy($id);
            return redirect()->route('admin-daftar-perencanaan');
        }
    }
