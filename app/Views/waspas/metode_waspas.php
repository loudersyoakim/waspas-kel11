<?= $this->extend('waspas/templates/dashboard'); ?>

<?= $this->section('page-content'); ?>
<style>
  .nav-tabs {
    border-bottom: none;
    /* hilangkan border bawah tab */
  }

  .tab-content {
    border: 1px solid #dee2e6;
    border-top: none;
    background-color: white;
    padding: 1rem;
    border-radius: 0 0 0.375rem 0.375rem;
  }

  #waspas .nav-link {
    color: #7a5b12;
    font-weight: normal;
  }

  #waspas .nav-link.active {
    color: #000 !important;
    background-image: linear-gradient(180deg,
        rgba(0, 0, 0, 0.1) 0%,
        rgba(213, 171, 45, 0.2) 10%,
        rgba(255, 255, 255, 1) 50%);
  }

  #waspas {
    display: flex !important;
    width: 100%;
    padding-left: 0;
    margin-bottom: 0;
    list-style: none;
    border-bottom: 1px solid #dee2e6;
  }

  #waspas>li {
    flex: 1 1 0;
    text-align: center;
  }

  #waspas>li>button.nav-link {
    width: 100%;
    border-radius: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
</style>
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3" style="color: #7a5b12;"><?= esc($title) ?></h1>
  </div>
  <ul class="nav nav-tabs" id="waspas" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="kriteria-bobot-tab" data-bs-toggle="tab" data-bs-target="#kriteria-bobot" type="button" role="tab" aria-controls="kriteria-bobot" aria-selected="true">
        Kriteria dan Bobot
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="Matriks-keputusan-tab" data-bs-toggle="tab" data-bs-target="#Matriks-keputusan" type="button" role="tab" aria-controls="Matriks-keputusan" aria-selected="false">
        Matriks Keputusan
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="Matriks-ternormalisasi-tab" data-bs-toggle="tab" data-bs-target="#Matriks-ternormalisasi" type="button" role="tab" aria-controls="Matriks-ternormalisasi" aria-selected="false">
        Matriks Ternormalisasi
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="nilai-pref-saw-tab" data-bs-toggle="tab" data-bs-target="#nilai-pref-saw" type="button" role="tab" aria-controls="nilai-pref-saw" aria-selected="false">
        Nilai Pref. SAW (Q<sup>1</sup>)
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="nilai-pref-wp-tab" data-bs-toggle="tab" data-bs-target="#nilai-pref-wp" type="button" role="tab" aria-controls="nilai-pref-wp" aria-selected="false">
        Nilai Pref. WP (Q<sup>2</sup>)
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="nilai-pref-waspas-tab" data-bs-toggle="tab" data-bs-target="#nilai-pref-waspas" type="button" role="tab" aria-controls="nilai-pref-waspas" aria-selected="false">
        Nilai Pref. WASPAS (Q)
      </button>
    </li>
  </ul>

  <div class="tab-content">

    <!-- Kriteria & Bobot -->
    <div class="tab-pane fade show active" id="kriteria-bobot" role="tabpanel" aria-labelledby="kriteria-bobot-tab">
      <p class="mt-2"><strong>Normalisasi Bobot:</strong></p>
      <p style="font-size: 18px; margin-top: -10px;" class="mb-4">
        Bobot Ternormalisasi =
        <math style="font-size: 18px;">
          <mfrac>
            <mrow>
              <mi>Bobot&nbsp;Kriteria</mi>
            </mrow>
            <mrow>
              <mi>Total&nbsp;Seluruh&nbsp;Bobot</mi>
            </mrow>
          </mfrac>
        </math>
      </p>
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table" style="color: black; background-color:#2222">
            <tr>
              <th style="width: 40%;">Kriteria</th>
              <th style="width: 20%;">Bobot Kriteria</th>
              <th style="width: 20%;">Bobot Ternormalisasi</th>
              <th style="width: 20%;">Atribut Kriteria</th>
            </tr>
          </thead>
          <tbody class="table-group-divider" style="color: black;">
            <?php foreach ($kriterias as $k): ?>
              <tr>
                <td><?= esc($k['kriteria']) ?></td>
                <td><?= esc($k['bobot_kriteria']) ?></td>
                <td><?= number_format($k['bobot_norm'], 4) ?></td>
                <td><?= esc($k['atribut']) ?></td>
              </tr>
            <?php endforeach ?>
            <!-- Baris Total di Bawah -->
            <tr style="font-weight: bold; background-color: #f0f0f0;">
              <td>Total</td>
              <td></td>
              <td><?= esc($totalNorm) ?></td>
              <td></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Matriks Keputusan X -->
    <div class="tab-pane fade" id="Matriks-keputusan" role="tabpanel" aria-labelledby="Matriks-keputusan-tab">
      <p class="mt-2"><strong>Matriks Keputusan (X):</strong></p>
      <!-- Rumus Matriks Keputusan -->
      <math xmlns="http://www.w3.org/1998/Math/MathML" display="block">
        <mi>X</mi>
        <mo>=</mo>
        <mo>[</mo>
        <mtable columnalign="center" rowspacing="3pt">
          <mtr>
            <mtd>
              <msub>
                <mi>x</mi>
                <mn>01</mn>
              </msub>
            </mtd>
            <mtd>
              <mo>&#x2026;</mo>
            </mtd>
            <mtd>
              <msub>
                <mi>x</mi>
                <mrow>
                  <mn>0</mn>
                  <mi>j</mi>
                </mrow>
              </msub>
            </mtd>
            <mtd>
              <mo>&#x2026;</mo>
            </mtd>
            <mtd>
              <msub>
                <mi>x</mi>
                <mrow>
                  <mn>0</mn>
                  <mi>n</mi>
                </mrow>
              </msub>
            </mtd>
          </mtr>
          <mtr>
            <mtd>
              <mo>&#x22EE;</mo>
            </mtd>
            <mtd>
              <mo>&#x22F1;</mo>
            </mtd>
            <mtd>
              <mo>&#x22EE;</mo>
            </mtd>
            <mtd>
              <mo>&#x22F1;</mo>
            </mtd>
            <mtd>
              <mo>&#x22EE;</mo>
            </mtd>
          </mtr>
          <mtr>
            <mtd>
              <msub>
                <mi>x</mi>
                <mrow>
                  <mi>i</mi>
                  <mn>1</mn>
                </mrow>
              </msub>
            </mtd>
            <mtd>
              <mo>&#x2026;</mo>
            </mtd>
            <mtd>
              <msub>
                <mi>x</mi>
                <mrow>
                  <mi>i</mi>
                  <mi>j</mi>
                </mrow>
              </msub>
            </mtd>
            <mtd>
              <mo>&#x2026;</mo>
            </mtd>
            <mtd>
              <msub>
                <mi>x</mi>
                <mrow>
                  <mi>i</mi>
                  <mi>n</mi>
                </mrow>
              </msub>
            </mtd>
          </mtr>
          <mtr>
            <mtd>
              <mo>&#x22EE;</mo>
            </mtd>
            <mtd>
              <mo>&#x22F1;</mo>
            </mtd>
            <mtd>
              <mo>&#x22EE;</mo>
            </mtd>
            <mtd>
              <mo>&#x22F1;</mo>
            </mtd>
            <mtd>
              <mo>&#x22EE;</mo>
            </mtd>
          </mtr>
          <mtr>
            <mtd>
              <msub>
                <mi>x</mi>
                <mrow>
                  <mi>m</mi>
                  <mn>1</mn>
                </mrow>
              </msub>
            </mtd>
            <mtd>
              <mo>&#x2026;</mo>
            </mtd>
            <mtd>
              <msub>
                <mi>x</mi>
                <mrow>
                  <mi>m</mi>
                  <mi>j</mi>
                </mrow>
              </msub>
            </mtd>
            <mtd>
              <mo>&#x2026;</mo>
            </mtd>
            <mtd>
              <msub>
                <mi>x</mi>
                <mrow>
                  <mi>m</mi>
                  <mi>n</mi>
                </mrow>
              </msub>
            </mtd>
          </mtr>
        </mtable>
        <mo>]</mo>
        <mspace linebreak="newline" />
        <mrow>
          <mo>(</mo>
          <mi>i</mi>
          <mo>=</mo>
          <mn>0</mn>
          <mo>,</mo>
          <mn>1</mn>
          <mo>,</mo>
          <mn>2</mn>
          <mo>,</mo>
          <mo>&#x2026;</mo>
          <mo>,</mo>
          <mi>m</mi>
          <mo>;</mo>
          <mi>j</mi>
          <mo>=</mo>
          <mn>1</mn>
          <mo>,</mo>
          <mn>2</mn>
          <mo>,</mo>
          <mo>&#x2026;</mo>
          <mo>,</mo>
          <mi>n</mi>
          <mo>)</mo>
        </mrow>
      </math>
      <br>
      <!-- Tabel Matriks Keputusan -->
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th style="width: 20%;">Nama Karyawan</th>
              <?php foreach ($kriterias as $j => $k): ?>
                <th>
                  <span data-bs-toggle="tooltip" title="<?= esc($k['kriteria']) ?>">
                    C<sub><?= $j + 1 ?></sub>
                  </span>
                </th>
              <?php endforeach ?>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($data_karyawan)): ?>
              <?php foreach ($data_karyawan as $karyawan): ?>
                <tr>
                  <td><?= esc($karyawan['nama']) ?></td>
                  <?php foreach ($kriterias as $k):
                    $field = 'nilai_' . $k['id'];
                    $nilai = array_key_exists($field, $karyawan) ? $karyawan[$field] : '0';
                  ?>
                    <td><?= esc($nilai) ?></td>
                  <?php endforeach; ?>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="<?= 1 + count($kriterias) ?>" class="text-center text-muted">
                  Belum ada data karyawan.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <br>
    </div>

    <!-- Matriks Ternormalisasi R -->
    <div class="tab-pane fade" id="Matriks-ternormalisasi" role="tabpanel" aria-labelledby="Matriks-ternormalisasi-tab">
      <p class="mt-2"><strong>Nilai Max dan Min per Kriteria:</strong></p>
      <table border="1" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th style="width:40%;">Kriteria</th>
            <th style="width:20%;">Nilai Max</th>
            <th style="width:20%;">Nilai Min</th>
            <th style="width:20%;">Atribut</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          foreach ($kriteria as $k):
            $id = $k['id'];
            $atribut = $k['atribut'];

            // Ambil nilai-nilai berdasarkan id kriteria
            if (isset($nilaiPerKriteria[$id]) && count($nilaiPerKriteria[$id]) > 0) {
              $maxVal = max($nilaiPerKriteria[$id]);
              $minVal = min($nilaiPerKriteria[$id]);
            } else {
              $maxVal = '-';
              $minVal = '-';
            }

            // Tooltip dari nama kriteria di $kriterias[$i - 1]['kriteria']
            $tooltipText = isset($kriterias[$i - 1]['kriteria']) ? $kriterias[$i - 1]['kriteria'] : 'Kriteria tidak ditemukan';
          ?>
            <tr>
              <td>
                <span data-bs-toggle="tooltip" data-bs-placement="top" title="<?= esc($tooltipText) ?>">
                  C<sub><?= $i ?></sub>
                </span>
              <td><?= esc($k['max']) ?></td>
              <td><?= esc($k['min']) ?></td>
              <td><?= esc($k['atribut']) ?></td>
            </tr>

          <?php $i++;
          endforeach; ?>
        </tbody>
      </table>

      <br>
      <p><strong>Normalisasi Benefit:</strong></p>
      <math xmlns="http://www.w3.org/1998/Math/MathML">
        <msub>
          <mi>R</mi>
          <mi>ij</mi>
        </msub>
        <mo>=</mo>
        <mfrac>
          <msub>
            <mi>x</mi>
            <mi>ij</mi>
          </msub>
          <mrow>
            <mo>max</mo>
            <mo>{</mo>
            <msub>
              <mi>x</mi>
              <mi>ij</mi>
            </msub>
            <mo>}</mo>
          </mrow>
        </mfrac>
      </math>
      <br>
      <br>
      <p><strong>Normalisasi Cost:</strong></p>
      <math xmlns="http://www.w3.org/1998/Math/MathML">
        <msub>
          <mi>R</mi>
          <mi>ij</mi>
        </msub>
        <mo>=</mo>
        <mfrac>
          <mrow>
            <mo>min</mo>
            <mo>{</mo>
            <msub>
              <mi>x</mi>
              <mi>ij</mi>
            </msub>
            <mo>}</mo>
          </mrow>
          <msub>
            <mi>x</mi>
            <mi>ij</mi>
          </msub>
        </mfrac>
      </math>
      <br>
      <br>
      <p><strong>Matriks Ternormalisasi:</strong></p>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Nama</th>
            <?php foreach ($kriterias as $j => $k): ?>
              <th>C<sub><?= $j + 1 ?></sub></th>
            <?php endforeach ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data_karyawan as $dk): ?>
            <tr>
              <td><?= esc($dk['nama']) ?></td>
              <?php foreach ($dk['R'] as $rij): ?>
                <td><?= number_format($rij, 4) ?></td>
              <?php endforeach ?>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>

    <!-- Nilai Pref. SAW Q1 -->
    <div class="tab-pane fade" id="nilai-pref-saw" role="tabpanel" aria-labelledby="nilai-pref-saw-tab">
      <!-- Penjelasan dan Rumus -->
      <p class="mt-2">Menghitung nilai preferensi dari alternatif ke-<i>i</i>, berdasarkan metode SAW sebagai berikut:</p>
      <math xmlns="http://www.w3.org/1998/Math/MathML" display="block">
        <msub>
          <mi>Q</mi>
          <mn>1</mn>
        </msub>
        <mi>i</mi>
        <mo>=</mo>
        <munderover>
          <mo>&#x2211;</mo>
          <mrow>
            <mi>j</mi>
            <mo>=</mo>
            <mn>1</mn>
          </mrow>
          <mi>m</mi>
        </munderover>
        <msub>
          <mi>r</mi>
          <mrow>
            <mi>i</mi>
            <mi>j</mi>
          </mrow>
        </msub>
        <msub>
          <mi>w</mi>
          <mi>j</mi>
        </msub>
      </math>
      <p>dengan: i = 1, 2, ..., m ; j = 1, 2, ..., n</p>
      <table class="table table-striped">
        <thead>
          <tr>
            <th style="width:50%">Nama Karyawan</th>
            <th style="width:50%">Q<sup>1</sup></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data_karyawan as $dk): ?>
            <tr>
              <td><?= esc($dk['nama']) ?></td>
              <td><?= number_format($dk['Q1'], 4) ?></td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>

    <!-- Nilai Pref. WP (Q²) -->
    <div class="tab-pane fade" id="nilai-pref-wp" role="tabpanel" aria-labelledby="nilai-pref-wp-tab">
      <p class="mt-2"><strong>Menghitung nilai preferensi dari alternatif ke-<i>i</i>, berdasarkan metode WP sebagai berikut:</strong></p>
      <math xmlns="http://www.w3.org/1998/Math/MathML" display="block">
        <msub>
          <mi>Q</mi>
          <mn>2</mn>
        </msub>
        <mi>i</mi>
        <mo>=</mo>
        <msup>
          <mrow>
            <munderover>
              <mo>∏</mo>
              <mrow>
                <mi>j=1</mi>
              </mrow>
              <mi>n</mi>
            </munderover>
            <msub>
              <mi>r</mi>
              <mrow>
                <mi>i</mi>
                <mi>j</mi>
              </mrow>
            </msub>
            <msup>
              <mi> </mi>
              <msub>
                <mi>w</mi>
                <mi>j</mi>
              </msub>
            </msup>
          </mrow>
          <mrow>
            <mn>1</mn>
          </mrow>
        </msup>
      </math>
      <p>dengan: i = 1, 2, ..., m ; j = 1, 2, ..., n</p>

      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th style="width:50%">Nama Karyawan</th>
              <th style="width:50%">Q<sup>2</sup></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($data_karyawan as $dk): ?>
              <tr>
                <td><?= esc($dk['nama']) ?></td>
                <td><?= number_format($dk['Q2'], 4) ?></td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
    </div>


    <!-- Nilai Pref. WASPAS (Q) -->
    <div class="tab-pane fade" id="nilai-pref-waspas" role="tabpanel" aria-labelledby="nilai-pref-waspas-tab">
      <p class="mt-2"><strong>Menghitung nilai preferensi WASPAS dari alternatif ke-<i>i</i> :</strong></p>
      <math xmlns="http://www.w3.org/1998/Math/MathML" display="block">
        <!-- Q_i = ½ Q^1_i + ½ Q^2_i -->
        <msub>
          <mi>Q</mi>
          <mi>i</mi>
        </msub>
        <mo>=</mo>
        <mfrac>
          <mn>1</mn>
          <mn>2</mn>
        </mfrac>
        <msubsup>
          <mi>Q</mi>
          <mi>i</mi>
          <mn>1</mn>
        </msubsup>
        <mo>+</mo>
        <mfrac>
          <mn>1</mn>
          <mn>2</mn>
        </mfrac>
        <msubsup>
          <mi>Q</mi>
          <mi>i</mi>
          <mn>2</mn>
        </msubsup>
      </math>


      <p>dengan: i = 1, 2, ..., m</p>

      <!-- Tabel Hasil Q WASPAS -->
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th style="width:50%">Nama Karyawan</th>
              <th style="width:50%">Q</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($data_karyawan as $dk): ?>
              <tr>
                <td><?= esc($dk['nama']) ?></td>
                <td><?= number_format($dk['Q'], 4) ?></td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Pastikan jQuery dan Bootstrap JS sudah dimuat -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var triggerTabList = [].slice.call(document.querySelectorAll('#waspas .nav-link'));
    triggerTabList.forEach(function(triggerEl) {
      var tab = new bootstrap.Tab(triggerEl);

      // Saat user klik tab, simpan key ke localStorage
      triggerEl.addEventListener('shown.bs.tab', function(e) {
        localStorage.setItem('activeWaspasTab', e.target.getAttribute('data-bs-target'));
      });
    });

    // On load: baca dari localStorage, jika ada maka buka tab itu
    var activeTab = localStorage.getItem('activeWaspasTab');
    if (activeTab) {
      var triggerEl = document.querySelector('#waspas button[data-bs-target="' + activeTab + '"]');
      if (triggerEl) {
        new bootstrap.Tab(triggerEl).show();
      }
    }
  });
</script>

<?= $this->endSection() ?>