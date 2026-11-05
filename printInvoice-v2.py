import os
import threading
from flask import Flask, jsonify, request
from flask_cors import CORS
import mysql.connector
import win32con
import win32print
import win32ui
import arabic_reshaper
from bidi.algorithm import get_display
from PIL import Image as PILImage, ImageWin

os.environ['TZ'] = 'Asia/Riyadh'

app = Flask(__name__)
CORS(app)


def shape_ar(text):
    return get_display(arabic_reshaper.reshape(str(text)))


class InvoicePrintingSystem:
    def __init__(self):
        self.db_config = {
            'host': 'localhost',
            'user': 'root',
            'password': '',
            'database': 'pointdb',
            'charset': 'utf8',
            'time_zone': '+03:00'
        }
        self.current_invoice = None
        self.current_customer = None
        self.current_user = None
        self.current_items = []
        self.proast_items = []
        self.shawerma_items = []

        self.printer_settings = {
            'main': 'CK710',
            'proast': 'CK710',
            'shawerma': 'CK710'
        }

    def set_printer(self, printer_type, printer_name):
        if printer_type in ['main', 'proast', 'shawerma']:
            self.printer_settings[printer_type] = printer_name
            return True
        return False

    def process_invoice(self, invoice_id):
        try:
            self._load_invoice_data(invoice_id)
            self._print_invoice("main")
            self._print_invoice("proast")
            self._print_invoice("shawerma")
            return True, f"print invoice num: {invoice_id}"
        except Exception as e:
            return False, f"error in prosse for invoice num: {str(e)}"

    def _load_invoice_data(self, invoice_id):
        conn = None
        cursor = None
        try:
            conn = mysql.connector.connect(**self.db_config)
            cursor = conn.cursor(dictionary=True)

            cursor.execute("SELECT * FROM invoices WHERE id = %s", (invoice_id,))
            self.current_invoice = cursor.fetchone()
            if not self.current_invoice:
                raise Exception("لم يتم العثور على الفاتورة")

            customer_name = self.current_invoice['customerName']
            cursor.execute("SELECT * FROM customername WHERE customerName = %s", (customer_name,))
            self.current_customer = cursor.fetchone() or {
                'customerName': customer_name,
                'phone': '',
                'address': '',
                'qrAddress': '',
                'priceDelivery': 0
            }

            cursor.execute("SELECT * FROM users WHERE id = %s", (self.current_invoice['userId'],))
            self.current_user = cursor.fetchone() or {}

            cursor.execute("SELECT * FROM invoice_items WHERE invoiceId = %s", (invoice_id,))
            self.current_items = cursor.fetchall()
            self.proast_items = [item for item in self.current_items if item['sectionPrint'] == 1]
            self.shawerma_items = [item for item in self.current_items if item['sectionPrint'] == 2]

        finally:
            if cursor:
                cursor.close()
            if conn and conn.is_connected():
                conn.close()

    def _print_invoice(self, invoice_type):
        printer_name = self.printer_settings.get(invoice_type, win32print.GetDefaultPrinter())

        if invoice_type == "main":
            items = self.current_items
            title = "بضاعة المعمل"
        elif invoice_type == "proast":
            items = self.proast_items
            title = "نسخة بضاعة المعمل"
        else:
            items = self.shawerma_items
            title = "إيصال تشغيل قسم الشاورما"

        if not items and invoice_type != "main":
            return

        hdc = None
        try:
            hdc = win32ui.CreateDC()
            hdc.CreatePrinterDC(printer_name)
            hdc.StartDoc("Invoice")
            hdc.StartPage()

            printer_width = hdc.GetDeviceCaps(win32con.HORZRES)

            title_font = win32ui.CreateFont({
                "name": "Arial",
                "height": 50,
                "weight": 800,
            })
            header_font = win32ui.CreateFont({
                "name": "Arial",
                "height": 40,
                "weight": 700,
            })
            item_font = win32ui.CreateFont({
                "name": "Arial",
                "height": 30,
                "weight": 500,
            })
            small_font = win32ui.CreateFont({
                "name": "Arial",
                "height": 20,
                "weight": 400,
            })

            thick_pen = win32ui.CreatePen(win32con.PS_SOLID, 3, 0)
            normal_pen = win32ui.CreatePen(win32con.PS_SOLID, 1, 0)
            dotted_pen = win32ui.CreatePen(win32con.PS_DOT, 1, 0)

            
            # اللوجو
            # C:\xampp\htdocs\point-v8\assets\images\logoKh.png
            # self.logo_path = "assets/images/logoKh.png"
             
            

            

            def print_centered(text, y, font=title_font):
                hdc.SelectObject(font)
                display_text = shape_ar(text)
                text_width = hdc.GetTextExtent(display_text)[0]
                x = (printer_width - text_width) // 2
                hdc.TextOut(x, y, display_text)
                return y + hdc.GetTextExtent(display_text)[1] + 10

            def draw_thick_line(x1, y1, x2, y2):
                hdc.SelectObject(thick_pen)
                hdc.MoveTo(x1, y1)
                hdc.LineTo(x2, y2)
                hdc.SelectObject(normal_pen)

            def draw_dotted_line(x1, y1, x2, y2):
                hdc.SelectObject(dotted_pen)
                hdc.MoveTo(x1, y1)
                hdc.LineTo(x2, y2)
                hdc.SelectObject(normal_pen)

            y_pos = 50
            try:
                stamp_path = os.path.join(os.path.dirname(os.path.abspath(__file__)), "assets", "images", "logoKh.png")
                if os.path.exists(stamp_path):
                    stamp_size = min(170, printer_width - 40)
                    stamp_x = (printer_width - stamp_size) // 2

                    logo_img = PILImage.open(stamp_path)
                    if logo_img.mode in ("RGBA", "LA") or ("transparency" in logo_img.info):
                        bg = PILImage.new("RGBA", logo_img.size, (255, 255, 255, 255))
                        logo_img = PILImage.alpha_composite(bg, logo_img.convert("RGBA")).convert("RGB")
                    else:
                        logo_img = logo_img.convert("RGB")

                    logo_img = logo_img.resize((stamp_size, stamp_size), PILImage.LANCZOS)
                    logo_bmp = ImageWin.Dib(logo_img)
                    logo_bmp.draw(hdc.GetHandleOutput(), (stamp_x, y_pos, stamp_x + stamp_size, y_pos + stamp_size))
                    y_pos += stamp_size + 15
                else:
                    print(f"تحذير: ملف اللوجو غير موجود في المسار: {stamp_path}")
            except Exception as e:
                print(f"خطأ في طباعة اللوجو: {e}")
            y_pos += 30              
            y_pos = print_centered(title, y_pos, title_font)
            y_pos += 10
#   نتيجة المعالجة: True - تم طباعة الفاتورة رقم 243
            y_pos = print_centered(f"رقم الفاتورة: {self.current_invoice['id']}", y_pos, header_font)
            y_pos = print_centered(f"التاريخ: {self.current_invoice.get('date', '')}", y_pos, item_font)
            y_pos += 15

            line_start_x = max(10, (printer_width - 500) // 2)
            draw_thick_line(line_start_x, y_pos, line_start_x + 500, y_pos)
            y_pos += 8
            draw_thick_line(line_start_x, y_pos, line_start_x + 500, y_pos)
            y_pos += 30

            y_pos = print_centered(f"المستخدم: {self.current_user.get('userName', '')}", y_pos, item_font)
            y_pos = print_centered(f"اسم العميل: {self.current_customer.get('customerName', '')}", y_pos, header_font)

            invoice_kind = str(self.current_invoice.get('invoiceType', '')).strip().lower()
            if invoice_kind in ('delivery', 'توصيل'):
                if self.current_customer.get('phone', ''):
                    y_pos = print_centered(f"رقم الجوال: {self.current_customer.get('phone', '')}", y_pos, item_font)
                if self.current_customer.get('address', ''):
                    y_pos = print_centered(f"العنوان: {self.current_customer.get('address', '')}", y_pos, item_font)
                y_pos += 15

            if invoice_type in ("main", "proast"):
                col_widths = [90, 220, 120, 120]
                headers = ["الكمية", "الصنف", "السعر", "الإجمالي"]
            else:
                col_widths = [100, 350]
                headers = ["الكمية", "الصنف"]

            total_width = sum(col_widths)
            start_x = (printer_width - total_width) // 2

            draw_thick_line(start_x, y_pos, start_x + total_width, y_pos)
            y_pos += 30

            hdc.SelectObject(header_font)
            for i, header in enumerate(headers):
                h_text = shape_ar(header)
                x = start_x + sum(col_widths[:i]) + (col_widths[i] - hdc.GetTextExtent(h_text)[0]) // 2
                hdc.TextOut(x, y_pos, h_text)

            y_pos += hdc.GetTextExtent(shape_ar(headers[0]))[1] + 15
            draw_dotted_line(start_x, y_pos, start_x + total_width, y_pos)
            y_pos += 20

            for item in items:
                hdc.SelectObject(header_font)
                qty_num = float(item.get('count', 0))
                qty_text = shape_ar(f"{qty_num:g}")
                item_text = shape_ar(item.get('itemName', ''))

                x_qty = start_x + (col_widths[0] - hdc.GetTextExtent(qty_text)[0]) // 2
                hdc.TextOut(x_qty, y_pos, qty_text)

                x_item = start_x + col_widths[0] + (col_widths[1] - hdc.GetTextExtent(item_text)[0]) // 2
                hdc.TextOut(x_item, y_pos, item_text)

                row_height = max(
                    hdc.GetTextExtent(qty_text)[1],
                    hdc.GetTextExtent(item_text)[1]
                )

                if invoice_type in ("main", "proast"):
                    price_num = float(item.get('finalPrice', 0))
                    total_item = qty_num * price_num

                    price_text = shape_ar(f"{price_num:.2f}")
                    total_text = shape_ar(f"{total_item:.2f}")

                    price_x = start_x + col_widths[0] + col_widths[1] + (col_widths[2] - hdc.GetTextExtent(price_text)[0]) // 2
                    total_x = start_x + col_widths[0] + col_widths[1] + col_widths[2] + (col_widths[3] - hdc.GetTextExtent(total_text)[0]) // 2

                    hdc.TextOut(price_x, y_pos, price_text)
                    hdc.TextOut(total_x, y_pos, total_text)

                    row_height = max(
                        row_height,
                        hdc.GetTextExtent(price_text)[1],
                        hdc.GetTextExtent(total_text)[1]
                    )

                y_pos += row_height + 15

                if item.get('commint'):
                    hdc.SelectObject(item_font)
                    comment_text = shape_ar(f"** {item['commint']}")
                    x_comment = start_x + col_widths[0] + (sum(col_widths[1:]) - hdc.GetTextExtent(comment_text)[0]) // 2
                    hdc.TextOut(x_comment, y_pos, comment_text)
                    y_pos += hdc.GetTextExtent(comment_text)[1] + 20

            draw_dotted_line(start_x, y_pos, start_x + total_width, y_pos)
            y_pos += 25
            draw_thick_line(start_x, y_pos, start_x + total_width, y_pos)
            y_pos += 40

            if invoice_type in ("main", "proast"):
                total_final = float(self.current_invoice.get('totalFinalPrice', 0))
                totals = [f"الإجمالي شامل الضريبة: {total_final:.2f}"]

                if invoice_kind in ('delivery', 'توصيل'):
                    delivery_price = float(self.current_customer.get('priceDelivery', 0))
                    totals.extend([
                        f"التوصيل: {delivery_price:.2f}",
                        f"الإجمالي بعد التوصيل: {total_final + delivery_price:.2f}"
                    ])

                for total in totals:
                    y_pos = print_centered(total, y_pos, header_font)

                y_pos += 25

            y_pos += 200
            y_pos = print_centered("..", y_pos, small_font)

            hdc.EndPage()
            hdc.EndDoc()

        except Exception as e:
            raise Exception(f"خطأ في الطباعة على طابعة {printer_name}: {str(e)}")
        finally:
            if hdc:
                hdc.DeleteDC()


invoice_system = InvoicePrintingSystem()


@app.route('/set-printers', methods=['POST', 'OPTIONS'])
def set_printers():
    if request.method == 'OPTIONS':
        response = jsonify()
        response.headers.add('Access-Control-Allow-Origin', '*')
        response.headers.add('Access-Control-Allow-Headers', 'Content-Type')
        response.headers.add('Access-Control-Allow-Methods', 'POST, OPTIONS')
        return response

    try:
        data = request.get_json()
        available_printers = [printer[2] for printer in win32print.EnumPrinters(2)]

        for printer_type in ['main', 'proast', 'shawerma']:
            if printer_type in data:
                if data[printer_type] in available_printers:
                    invoice_system.set_printer(printer_type, data[printer_type])
                else:
                    return jsonify({
                        "error": f"الطابعة {data[printer_type]} غير متاحة",
                        "available_printers": available_printers
                    }), 400

        return jsonify({
            "message": "تم تحديث إعدادات الطابعات بنجاح",
            "current_settings": invoice_system.printer_settings
        }), 200

    except Exception as e:
        return jsonify({"error": str(e)}), 500


@app.route('/print-number', methods=['POST', 'OPTIONS'])
def handle_print_request():
    if request.method == 'OPTIONS':
        response = jsonify()
        response.headers.add('Access-Control-Allow-Origin', '*')
        response.headers.add('Access-Control-Allow-Headers', 'Content-Type')
        response.headers.add('Access-Control-Allow-Methods', 'POST, OPTIONS')
        return response

    try:
        data = request.get_json()
        number = data.get('number')

        if number is None:
            return jsonify({"error": "يجب إرسال رقم الفاتورة في حقل 'number'"}), 400

        if not isinstance(number, int):
            try:
                number = int(number)
            except ValueError:
                return jsonify({"error": "رقم الفاتورة يجب أن يكون رقماً صحيحاً"}), 400

        def process_invoice():
            success, message = invoice_system.process_invoice(number)
            print(f"نتيجة المعالجة: {success} - {message}")

        threading.Thread(target=process_invoice, daemon=True).start()

        return jsonify({
            "status": "جاري المعالجة",
            "number": number,
            "message": "تم استلام طلب الطباعة بنجاح",
            "printers_used": invoice_system.printer_settings
        }), 200

    except Exception as e:
        return jsonify({"error": str(e)}), 500


if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)