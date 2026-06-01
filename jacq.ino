#include <DHT.h>
#define DHTPIN 4
#define DHTTYPE DHT11
DHT dht(DHTPIN, DHTTYPE);
int mq2 = A0;
int yellowLED = 6;
int redLED = 7;
int buzzer = 8;
float roomTemp = 25.0;
void setup() {
  Serial.begin(9600);
  pinMode(yellowLED, OUTPUT);
  pinMode(redLED, OUTPUT);
  pinMode(buzzer, OUTPUT);
  dht.begin();
}
void loop() {
  float temp = dht.readTemperature();
  int smoke = analogRead(mq2);
  float threshold = roomTemp * 1.2;
  bool highTemp = temp >= threshold;
  bool smokeDetected = smoke > 300;
  // STAGE 3 : DANGER
  if(highTemp && smokeDetected){
    digitalWrite(redLED, HIGH);
    tone(buzzer, 1000);
    Serial.println("DANGER");
  }
  // STAGE 1 : TEMPERATURE WARNING
  else if(highTemp){
    digitalWrite(yellowLED, HIGH);
    digitalWrite(buzzer, HIGH);
    delay(300);
    digitalWrite(buzzer, LOW);
    delay(200);
    Serial.println("WARNING: HIGH TEMP");
  }
  // STAGE 2 : SMOKE ONLY
  else if(smokeDetected){
    digitalWrite(yellowLED, HIGH);
    digitalWrite(buzzer, HIGH);
    delay(600);
    digitalWrite(buzzer, LOW);
    delay(400);
 Serial.println("SMOKE DETECTED");
  }
  // NORMAL
  else{
    digitalWrite(yellowLED, LOW);
    digitalWrite(redLED, LOW);
    noTone(buzzer);
    Serial.println("NORMAL");
  }
  delay(1000);
}