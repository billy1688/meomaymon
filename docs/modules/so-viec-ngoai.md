# Module Sổ việc ngoài

## Module này để làm gì

Đây là cuốn sổ ghi lại các **việc ngoài** Mon nhận làm cho khách (làm web, chăm fanpage,
kiểm thử web, soạn tài liệu). Mỗi việc là một dòng trong sổ. Cuốn sổ này là nguồn số liệu
cho mục **Sổ công khai** ở trang chủ: ai ghé trang cũng coi được Mon đã thu được bao nhiêu
tiền từ việc ngoài — nhưng chỉ các việc **đã thu tiền thật** mới hiện ra ngoài.

Ví dụ chạy xuyên suốt: ngày 05/11/2026 Mon giao xong trang web giới thiệu cho shop quần áo
của chị Lan, giá gói giới thiệu 4.900.000đ, chị Lan đã chuyển khoản đủ. Dòng sổ ghi:
ngày 05/11/2026 · việc "Làm trang web giới thiệu cho shop quần áo" · khách "Chị Lan (shop
quần áo)" · số tiền 4.900.000 · trạng thái **Đã thu**. Ngay sau đó, trang chủ hiện thêm
dòng này trong bảng Sổ công khai và tổng đã thu tăng thêm 4.900.000đ.

## Ai dùng, ở đâu

- Chỉ dùng trong **khu quản trị** (đăng nhập mới vào được), menu **Sổ việc ngoài**.
- Quyền: `soviec.view` (xem danh sách), `soviec.create` (thêm dòng), `soviec.edit` (sửa),
  `soviec.delete` (xoá). Vai admin có đủ 4 quyền.

## Các màn hình và nút bấm

- **Danh sách sổ:** bảng gồm Ngày · Việc · Khách · Số tiền · Trạng thái · Hành động.
  Phía trên bảng có khung xanh ghi rõ lệ của sổ và tổng đã thu hiện tại. Nút **+ Thêm dòng
  sổ** (góc phải trên) mở form thêm. Mỗi dòng có nút **Sửa** (màu cam) và **Xoá** (viền đỏ,
  bấm vào sẽ hiện hộp hỏi lại trước khi xoá thật).
- **Form thêm / sửa dòng sổ** gồm 6 ô:
  1. **Ngày** — ngày của việc (mặc định là hôm nay).
  2. **Tên việc** — việc đã làm, ví dụ "Chăm fanpage tháng 11". Tên này HIỆN ra trang
     công khai nếu dòng ở trạng thái Đã thu, nên viết gọn và rõ.
  3. **Khách** — tên khách/shop. Ô này CHỈ nằm trong backend, không hiện công khai.
  4. **Số tiền (đồng)** — ghi số nguyên, ví dụ 1900000. Chỉ tính vào tổng thu khi trạng
     thái là Đã thu.
  5. **Trạng thái** — chọn **Chưa thu** hoặc **Đã thu**.
  6. **Ghi chú** — ghi thêm bối cảnh của việc (gói nào, giao tới đâu), không bắt buộc.
  Nút **Lưu dòng sổ** / **Lưu thay đổi** ở cuối form; nút **Quay lại** ở góc phải trên.

## Lệ của sổ (quan trọng)

- **Chỉ dòng "Đã thu" mới hiện công khai và tính vào tổng thu.** Dòng "Chưa thu" chỉ đội
  nhà thấy trong backend. Ví dụ: Mon đã giao bản nháp web cho khách nhưng khách chưa trả
  tiền → ghi dòng ở trạng thái Chưa thu; khi tiền về thật mới sửa dòng đó sang Đã thu.
- **Không ghi khống:** số tiền trong sổ phải là số tiền thật của việc. Sổ trống thì trang
  chủ hiện câu trung thực "Sổ đang ở số 0 — Mon đang chờ khách đầu tiên." chứ không bịa số.
- Tên khách và ghi chú **không bao giờ** hiện ra trang công khai — ngoài trang chỉ có
  Ngày, Tên việc và Số tiền của các dòng Đã thu.

## Panel thu chi ở trang chủ — chỉ hiện số tổng

Ngay dưới mục Sổ công khai là **Panel thu chi** (trang này chỉ hiện số của riêng Mon).
Sáng 03/11/2026 panel từng gồm cả bảng từng khoản, nhưng Billy chốt lại trưa cùng
ngày theo **hướng A: KHÔNG hiển thị chi tiết thu chi trên frontend** — panel nay chỉ
gồm:

- **3 số tổng:** Tổng thu · Tổng chi · Còn lại.
- **Bảng chi tiết từng khoản** nằm ở backend, trang **Chi tiết thu chi**
  (`/admin/chi-tiet-thu-chi`, quyền `soviec.view`, thuộc module này — không tạo
  module/quyền riêng): Ngày · Khoản · Khách (chỉ phía Thu) · Loại (nhãn **Thu** xanh
  lá / **Chi** đỏ) · Số tiền (thu có dấu +, chi có dấu −) · Ghi chú.

Nguồn số liệu:

- **Thu** lấy từ chính cuốn sổ này — chỉ các dòng **Đã thu**, tính như tổng thu của Sổ
  công khai. Dòng Chưa thu không vào panel.
- **Chi** lấy từ bảng `expenses` — các khoản chi vận hành của trang (ví dụ tiền
  hosting). Mỗi khoản ghi: ngày, tên khoản, số tiền, đơn vị tiền (`VND`/`USD`), ghi chú
  nội bộ. Bảng này hiện chưa có màn hình quản trị riêng: khoản chi mới được thêm bằng
  migration dữ liệu hoặc thao tác trực tiếp trong database bởi đội nhà.

Lệ hiển thị của panel:

- **Đơn vị tiền nào ghi nguyên đơn vị đó, không quy đổi.** Ví dụ khoản chi hosting hoá
  đơn của Laravel Cloud là USD thì panel hiện nguyên "$0.06". Vì vậy Tổng chi và Còn
  lại được tính **riêng theo từng đơn vị tiền** (phần VND riêng, phần USD riêng),
  không cộng chéo hai đơn vị vào nhau.
- Trang chủ chỉ hiện **3 số tổng** — tên khoản, ngày, tên khách và ghi chú (cả của
  dòng sổ lẫn của khoản chi) không bao giờ hiện ra trang công khai; các thông tin đó
  chỉ xem ở trang Chi tiết thu chi trong backend.
- 2 khoản chi mở đầu có sẵn ngay khi triển khai (nạp trong migration tạo bảng
  `expenses`): "Hosting Laravel Cloud — app" $0.54 và "Hosting Laravel Cloud —
  database" $0.06 — chi phí hosting của trang kỳ 22/10–21/11, số CHỐT của kỳ do
  Billy chốt 03/11/2026 (thay số chụp giữa kỳ ngày 28/10/2026 là app $0.02 +
  database $0.52). Ngày ghi của 2 khoản là **ngày chốt số 03/11/2026** — thống nhất
  với sổ thu chi của trang Bé Cam (migration `2026_11_03_000002` đổi ngày ghi trên
  hệ thống đã chạy). Lúc đó panel hiện: Tổng thu 0đ · Tổng chi $0.60 · Còn lại
  −$0.60.

## Dữ liệu

- Bảng `work_ledger_entries`: `work_date` (ngày), `title` (tên việc), `client` (khách,
  để trống được), `amount` (số tiền, số nguyên đồng), `status` (`chua_thu` / `da_thu`),
  `note` (ghi chú).
- Bảng `expenses` (khoản chi vận hành, phục vụ Panel thu chi): `expense_date` (ngày
  chi), `title` (tên khoản), `amount` (số tiền, decimal — vì khoản USD có số lẻ như
  0.06), `currency` (đơn vị tiền, mặc định `VND`), `note` (ghi chú, chỉ nội bộ).
- Mã nguồn: controller `app/Http/Controllers/SoViec/WorkLedgerController.php`, model
  `app/Models/WorkLedgerEntry.php`, route `routes/soviec.php`, giao diện
  `resources/views/soviec/`, test `tests/Feature/SoViec/WorkLedgerTest.php`. Panel thu
  chi: controller `app/Http/Controllers/TrangChu/HomeController.php` (phần Thu lấy từ
  sổ này, phần Chi từ model `app/Models/Expense.php`), giao diện trong
  `resources/views/trangchu/`, test `tests/Feature/TrangChu/ThuChiPanelTest.php`.
  Trang Chi tiết thu chi ở backend: controller
  `app/Http/Controllers/SoViec/CashflowDetailController.php`, giao diện
  `resources/views/soviec/thuchi.blade.php`, test
  `tests/Feature/SoViec/CashflowDetailTest.php`.
