#include <Wire.h>
#include <LiquidCrystal_I2C.h>
LiquidCrystal_I2C lcd(0x27, 16, 2); // Agar na chale to 0x3F kar dena

#define LED 3       // Red LED - Right side neeche se 3rd pin
#define BUZZER 4     // Buzzer - D4 pin
#define BUTTON 5     // Button - D5 pin

String command = "";

void setup() {
  Serial.begin(115200);
  Wire.begin(21, 22); // SDA=D21, SCL=D22 - clear batana par raha hai
  lcd.init();
  lcd.backlight();
  
  pinMode(LED, OUTPUT);
  pinMode(BUZZER, OUTPUT);
  pinMode(BUTTON, INPUT_PULLUP);
  
  lcd.setCursor(0,0);
  lcd.print("EVM Booting...");
  delay(1500);
  lcd.clear();
  lcd.print("Scan Admin Face");
  lcd.setCursor(0,1);
  lcd.print("System Locked");
}

void loop() {
  if(Serial.available()){
    command = Serial.readStringUntil('\n');
    command.trim();
    
    // FLOWCHART STEP 1: Power ON ke baad Admin OK
    if(command == "ADMIN_OK"){
      lcd.clear();
      lcd.print("Admin Verified");
      lcd.setCursor(0,1);
      lcd.print("System Ready");
      digitalWrite(LED, HIGH);
      beep(1);
      delay(1000);
      digitalWrite(LED, LOW);
      resetLCD();
    }
    
    // FLOWCHART: Invalid Voter
    else if(command == "INVALID"){
      lcd.clear();
      lcd.print("Invalid Voter!");
      lcd.setCursor(0,1);
      lcd.print("Access Denied");
      for(int i=0; i<4; i++){ // Tez blink
        digitalWrite(LED, HIGH);
        delay(150);
        digitalWrite(LED, LOW);
        delay(150);
      }
      beep(2); // 2 Beep
      delay(1000);
      resetLCD();
    }
    
    // FLOWCHART: Already Voted
    else if(command == "ALREADY_VOTED"){
      lcd.clear();
      lcd.print("Already Voted!");
      lcd.setCursor(0,1);
      lcd.print("Duplicate Vote");
      digitalWrite(LED, HIGH);
      digitalWrite(BUZZER, HIGH); // Continuous beep
      delay(2500);
      digitalWrite(BUZZER, LOW);
      digitalWrite(LED, LOW);
      resetLCD();
    }
    
    // FLOWCHART STEP 8: Vote Successful
    else if(command == "SUCCESS"){
      lcd.clear();
      lcd.print("Vote Casted");
      lcd.setCursor(0,1);
      lcd.print("Successful!");
      digitalWrite(LED, HIGH);
      beep(1); // 1 Beep
      delay(1500);
      digitalWrite(LED, LOW);
      resetLCD();
    }
  }
}

void beep(int times){
  for(int i=0; i<times; i++){
    digitalWrite(BUZZER, HIGH);
    delay(200);
    digitalWrite(BUZZER, LOW);
    delay(200);
  }
}

void resetLCD(){
  digitalWrite(LED, LOW);
  digitalWrite(BUZZER, LOW);
  lcd.clear();
  lcd.print("System Ready");
  lcd.setCursor(0,1);
  lcd.print("Enter Voter CNIC");
}