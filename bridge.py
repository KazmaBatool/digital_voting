import serial, cv2, time
from flask import Flask, request
import threading

ser = serial.Serial('COM3', 115200, timeout=1) # Apna COM port dalna
time.sleep(2)
app = Flask(__name__)
system_locked = True

def send_to_esp(cmd):
    global system_locked
    if system_locked and cmd != "ADMIN_OK": return
    ser.write((cmd + '\n').encode())
    print(f"ESP << {cmd}")

def admin_face_check():
    global system_locked
    print("Admin ka face camera ke samne lao...")
    cap = cv2.VideoCapture(0)
    face_cascade = cv2.CascadeClassifier(cv2.data.haarcascades + 'haarcascade_frontalface_default.xml')
    while system_locked:
        ret, frame = cap.read()
        if not ret: break
        gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
        faces = face_cascade.detectMultiScale(gray, 1.3, 5)
        cv2.putText(frame, "Scan Admin Face", (10,30), cv2.FONT_HERSHEY_SIMPLEX, 1, (0,0,255), 2)
        cv2.imshow('Admin Verification', frame)
        if len(faces) > 0:
            time.sleep(1)
            send_to_esp("ADMIN_OK")
            system_locked = False
            print("Admin Verified! System Unlocked")
            break
        if cv2.waitKey(1) == ord('q'): break
    cap.release()
    cv2.destroyAllWindows()

@app.route('/esp_command', methods=['POST'])
def esp_command():
    cmd = request.form['cmd']
    send_to_esp(cmd)
    return "OK"

threading.Thread(target=admin_face_check).start()
if __name__ == '__main__':
    app.run(port=5000)