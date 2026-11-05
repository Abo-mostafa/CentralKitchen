from flask import Flask, request, jsonify
from flask_cors import CORS
import threading
import mysql.connector
import win32print
import win32ui
import win32con
import arabic_reshaper
from bidi.algorithm import get_display
from datetime import datetime, timedelta
import qrcode
import os



# تحديد المنطقة الزمنية
os.environ['TZ'] = 'Asia/Riyadh'  # للتوقيت السعودي

import tempfile
from PIL import Image, ImageWin
import os

app = Flask(__name__)
CORS(app)

class InvoicePrintingSystem:
    def __init__(self):
        self.db_config = {
            'host': 'localhost',
            'user': 'root',
            'password': '',
            'database': 'pointdb',
            'charset': 'utf8',
            'time_zone': '+03:00'  # التوقيت السعودي
        }
        self.current_invoice = None
        self.current_customer = None
        self.current_user = None
        self.current_items = []
        self.proast_items = []
        self.shawerma_items = []
        
        # إعدادات الطابعات
        self.printer_settings = {
            # 'main': 'PDF24',
            # 'proast': 'XP-80',
            # 'shawerma': 'PDF24'
            'main': 'Cashier',
            'proast': 'بروستد توصيل',
            'shawerma': 'شاورما'
        }
        
        # مسار الشعار
        self.logo_path = "assets/images/logo.png"
    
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
            return True, f"تم طباعة الفاتورة رقم {invoice_id}"
        except Exception as e:
            return False, f"خطأ في معالجة الفاتورة: {str(e)}"

    def _load_invoice_data(self, invoice_id):
        conn = None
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
            
            cursor.execute(f"SELECT * FROM users WHERE id = {self.current_invoice['userId']}")
            self.current_user = cursor.fetchone()
            
            cursor.execute(f"SELECT * FROM invoice_items WHERE invoiceId = {invoice_id}")
            self.current_items = cursor.fetchall()
            self.proast_items = [item for item in self.current_items if item['sectionPrint'] == 1]
            self.shawerma_items = [item for item in self.current_items if item['sectionPrint'] == 2]
            
        finally:
            if conn and conn.is_connected():
                cursor.close()
                conn.close()

    def _print_invoice(self, invoice_type):
        printer_name = self.printer_settings.get(invoice_type, win32print.GetDefaultPrinter())
        
        if invoice_type == "main":
            items = self.current_items
            title = "فاتورة ضريبية مبسطة"
        elif invoice_type == "proast":
            items = self.proast_items
            title = "إيصال تشغيل قسم البروست"
        else:
            items = self.shawerma_items
            title = "إيصال تشغيل قسم الشاورما"
        
        if not items and invoice_type != "main":
            return

        try:
            hdc = win32ui.CreateDC()
            hdc.CreatePrinterDC(printer_name)
            hdc.StartDoc("Invoice")
            hdc.StartPage()

            printer_width = hdc.GetDeviceCaps(win32con.HORZRES)
            # printer_width= 400
            printer_height = hdc.GetDeviceCaps(win32con.VERTRES)

            # إعداد الخطوط
            title_font = win32ui.CreateFont({
                "name": "Arial",
                "height": 60,
                "weight": 1000,
            })
            
            header_font = win32ui.CreateFont({
                "name": "Arial",
                "height": 50,
                "weight": 800,
            })
            
            item_font = win32ui.CreateFont({
                "name": "Arial",
                "height": 40,
                "weight": 600,
            })
            
            small_font = win32ui.CreateFont({
                "name": "Arial",
                "height": 30,
                "weight": 500,
            })
            
            # إنشاء قلم عريض للخطوط
            thick_pen = win32ui.CreatePen(win32con.PS_SOLID, 3, 0)  # خط عريض بسماكة 3 نقاط
            normal_pen = win32ui.CreatePen(win32con.PS_SOLID, 1, 0)  # خط عادي

            def print_centered(text, y, font=title_font):
                hdc.SelectObject(font)
                reshaped_text = arabic_reshaper.reshape(text)
                bidi_text = get_display(reshaped_text)
                text_width = hdc.GetTextExtent(bidi_text)[0]
                x = (printer_width - text_width) // 2
                hdc.TextOut(x, y, bidi_text)
                return y + hdc.GetTextExtent(bidi_text)[1] + 10
            

            def print_right(text, y, font=title_font):
                hdc.SelectObject(font)
                reshaped_text = arabic_reshaper.reshape(text)
                bidi_text = get_display(reshaped_text)
                text_width = hdc.GetTextExtent(bidi_text)[0]
                x = 10 +  text_width
                hdc.TextOut(x, y, bidi_text)
                return y + hdc.GetTextExtent(bidi_text)[1] + 10
            
            def draw_thick_line(x1, y1, x2, y2):
                # """رسم خط عريض"""
                hdc.SelectObject(thick_pen)
                hdc.MoveTo(x1, y1)
                hdc.LineTo(x2, y2)
                hdc.SelectObject(normal_pen)  # العودة للقلم العادي

            y_pos = 50  # بداية أعلى للصفحة
            
            # حساب أبعاد 3سم × 3سم (تحويل إلى نقاط)
            cm_to_points = 28.35  # 1 سم = 28.35 نقطة تقريباً
            item_size = int(6 * cm_to_points)  # 3 سم
            
            # وضع QR كود خدمة العملاء على اليسار واللوجو على اليمين
            left_margin = 50
            right_margin = 50
            
            # موضع QR كود خدمة العملاء (على اليسار)
            qr_customer_service_x = left_margin
            
            # موضع اللوجو (على اليمين)
            logo_x = printer_width - right_margin - item_size
            
            # طباعة QR كود خدمة العملاء
            try:
                qr = qrcode.QRCode(version=1, box_size=4, border=2)
                qr.add_data("0538808408")
                qr_img = qr.make_image(fill_color="black", back_color="white")
                qr_img = qr_img.resize((item_size, item_size), Image.LANCZOS)
                qr_bmp = ImageWin.Dib(qr_img)
                qr_bmp.draw(hdc.GetHandleOutput(), (qr_customer_service_x, y_pos, qr_customer_service_x + item_size, y_pos + item_size))
                
                # طباعة نص تحت QR
                hdc.SelectObject(small_font)
                text_y = y_pos + item_size + 10
                text_x = qr_customer_service_x + (item_size - hdc.GetTextExtent("تواصل معنا")[0]) // 2
                hdc.TextOut(text_x, text_y, "تواصل معنا")
            except Exception as e:
                print(f"خطأ في طباعة QR خدمة العملاء: {e}")
            
            # طباعة الشعار (على اليمين)
            try:
                if os.path.exists(self.logo_path):
                    logo_img = Image.open(self.logo_path)
                    logo_img = logo_img.resize((item_size, item_size), Image.LANCZOS)
                    logo_bmp = ImageWin.Dib(logo_img)
                    logo_bmp.draw(hdc.GetHandleOutput(), (logo_x, y_pos, logo_x + item_size, y_pos + item_size))
                    
                    # طباعة نص تحت اللوجو
                    hdc.SelectObject(small_font)
                    text_y = y_pos + item_size + 10
                    text_x = logo_x + (item_size - hdc.GetTextExtent("بالعافيه")[0]) // 2
                    hdc.TextOut(text_x, text_y, "بالعافيه")
            except Exception as e:
                print(f"خطأ في طباعة الشعار: {e}")
            
            # تحديث موضع Y للمحتوى التالي
            y_pos += item_size + 40  # المساحة للعنصر + النص + مسافة إضافية

            # طباعة عنوان الفاتورة
            y_pos = print_centered(title, y_pos, title_font)
            y_pos += 10
            
            # طباعة معلومات الفاتورة
            # عمل مربع حول رقم الفاتورة

            y_pos = print_centered(f"رقم الفاتورة: {self.current_invoice['id']}", y_pos, header_font)
            y_pos = print_centered(f"التاريخ: {self.current_invoice.get('date', '')}", y_pos, item_font)
            y_pos += 15
            start_x=10
              #  طباعة سطر تحت التاريخ - خط عريض
            draw_thick_line(start_x, y_pos, start_x + 500, y_pos)
            y_pos += 5
            draw_thick_line(start_x, y_pos, start_x + 500, y_pos)
            y_pos += 30
            
            start_x = printer_width
            

          


            # طباعة معلومات إضافية للفاتورة الرئيسية
            if invoice_type == "main" and self.current_user:
                y_pos = print_centered(f"الفرع: {self.current_user.get('branch', '')}", y_pos, item_font)
                if self.current_user.get('ceNumber', ''):
                    y_pos = print_centered(f"السجل التجاري: {self.current_user.get('ceNumber', '')}", y_pos, item_font)
                if self.current_user.get('taxNumber', ''):
                    y_pos = print_centered(f"الرقم الضريبي: {self.current_user.get('taxNumber', '')}", y_pos, item_font)
                y_pos += 15
            
            # طباعة معلومات العميل
            y_pos = print_centered(f"نوع الفاتورة: {self.current_invoice.get('invoiceType', '')}", y_pos, header_font)
            y_pos = print_centered(f"المستخدم: {self.current_user.get('userName', '')}", y_pos, item_font)
            y_pos = print_centered(f"اسم العميل: {self.current_customer.get('customerName', '')}", y_pos, item_font)
            
            if self.current_invoice.get('invoiceType', '').lower() == 'delivery':
                if self.current_customer.get('phone', ''):
                    y_pos = print_centered(f"رقم الجوال: {self.current_customer.get('phone', '')}", y_pos, item_font)
                if self.current_customer.get('address', ''):
                    y_pos = print_centered(f"العنوان: {self.current_customer.get('address', '')}", y_pos, item_font)
                y_pos += 15
            
            # طباعة جدول العناصر
            col_widths = [100, 300]
            if invoice_type == "main":
                col_widths.append(150)
            
            total_width = sum(col_widths)
            start_x = (printer_width - total_width) // 2


              # خط عريض فوق الجدول
            draw_thick_line(start_x, y_pos, start_x + total_width, y_pos)
            y_pos += 50

            
            
            # عناوين الأعمدة
            hdc.SelectObject(header_font)
            headers = ["الكمية", "الصنف"]
            if invoice_type == "main":
                headers.append("السعر")
            
            for i, header in enumerate(headers):
                x = start_x + sum(col_widths[:i]) + (col_widths[i] - hdc.GetTextExtent(header)[0]) // 2
                hdc.TextOut(x, y_pos, header)
            
            y_pos += hdc.GetTextExtent(headers[0])[1] + 10
            
            # خط عريض تحت العناوين
            draw_thick_line(start_x, y_pos, start_x + total_width, y_pos)
            y_pos += 15
            
            # طباعة العناصر
            hdc.SelectObject(header_font)
            for item in items:
                # الكمية
                quantity = str(item['count'])
                x = start_x + (col_widths[0] - hdc.GetTextExtent(quantity)[0]) // 2
                hdc.TextOut(x, y_pos, quantity)
                
                # اسم الصنف
                item_name = item['itemName']
                x = start_x + col_widths[0] + (col_widths[1] - hdc.GetTextExtent(item_name)[0]) // 2
                hdc.TextOut(x, y_pos, item_name)
                y_pos +=50

                # السعر (للإيصال الرئيسي فقط)
                if invoice_type == "main":
                    price = f"{item['price']:.2f}"
                    x = start_x + col_widths[0] + col_widths[1] + (col_widths[2] - hdc.GetTextExtent(price)[0]) // 2
                    hdc.TextOut(x, y_pos, price)
                
                y_pos += hdc.GetTextExtent(item_name)[1] + 10
            
                # طباعة الملاحظات إذا وجدت
                
                if item.get('commint', '') and invoice_type != "main":
                  hdc.SelectObject(item_font)
                  comment = f"** {item['commint']}"
                  x = start_x + col_widths[0] + (sum(col_widths[1:]) - hdc.GetTextExtent(comment)[0]) // 2
                  hdc.TextOut(x, y_pos, comment)
                  y_pos += hdc.GetTextExtent(comment)[1] + 20
                      


            y_pos += 20
            
            # خط عريض تحت الجدول
            draw_thick_line(start_x, y_pos, start_x + total_width, y_pos)
            y_pos += 50


            # طباعة الإجماليات للفاتورة الرئيسية
            if invoice_type == "main":
                hdc.SelectObject(header_font)
                totals = [
                    f"الإجمالي غير شامل الضريبة: {float(self.current_invoice['totalFinalPrice'] - self.current_invoice['totalVat']):.2f}",
                    f"الضريبة: {float(self.current_invoice['totalVat']):.2f}",
                    f"الإجمالي شامل الضريبة: {float(self.current_invoice['totalFinalPrice']):.2f}"
                ]
                
                if self.current_invoice.get('invoiceType', '').lower() == 'توصيل':
                    delivery_price = float(self.current_customer.get('priceDelivery', 0))
                    totals.extend([
                        f"التوصيل: {delivery_price:.2f}",
                        f"الإجمالي بعد التوصيل: {float(self.current_invoice['totalFinalPrice']) + delivery_price:.2f}"
                    ])
                
                for total in totals:
                    y_pos = print_centered(total, y_pos, header_font)
                
                y_pos += 25
            y_pos+= 200
            y_pos = print_centered("..", y_pos, small_font)
            # طباعة رموز QR للفاتورة الرئيسية
            if invoice_type == "main":
                qr_size = 250
                qr_x = (printer_width - qr_size) // 2
                


                # خط فاصل قبل QR أكواد العملاء
                draw_thick_line(start_x, y_pos, start_x + total_width, y_pos)
                y_pos += 20


                # QR للجوال
                if self.current_customer.get('phone', ''):
                    qr = qrcode.QRCode(version=1, box_size=6, border=2)
                    qr.add_data(self.current_customer['phone'])
                    qr_img = qr.make_image(fill_color="black", back_color="white")
                    qr_img = qr_img.resize((qr_size, qr_size), Image.LANCZOS)
                    qr_bmp = ImageWin.Dib(qr_img)
                    qr_bmp.draw(hdc.GetHandleOutput(), (qr_x, y_pos, qr_x + qr_size, y_pos + qr_size))
                    y_pos += qr_size + 50
                    y_pos = print_centered("التواصل مع العميل", y_pos, small_font)
                
                # QR للعنوان
                if self.current_customer.get('qrAddress', ''):
                    qr = qrcode.QRCode(version=1, box_size=6, border=2)
                    qr.add_data(self.current_customer['qrAddress'])
                    qr_img = qr.make_image(fill_color="black", back_color="white")
                    qr_img = qr_img.resize((qr_size, qr_size), Image.LANCZOS)
                    qr_bmp = ImageWin.Dib(qr_img)
                    qr_bmp.draw(hdc.GetHandleOutput(), (qr_x, y_pos, qr_x + qr_size, y_pos + qr_size))
                    y_pos += qr_size + 50
                    y_pos = print_centered("عنوان العميل", y_pos,item_font)
                    y_pos += 15
                    draw_thick_line(start_x, y_pos, start_x + 500, y_pos)
                    y_pos += 50
                


            hdc.EndPage()
            hdc.EndDoc()
            hdc.DeleteDC()
            
        except Exception as e:
            raise Exception(f"خطأ في الطباعة على طابعة {printer_name}: {str(e)}")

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
    app.run(host='0.0.0.0', port=8080, debug=True)
