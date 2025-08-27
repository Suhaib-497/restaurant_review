from fastapi import FastAPI
from pydantic import BaseModel
from textblob import TextBlob

app = FastAPI()

class ReviewText(BaseModel):
    text: str

@app.post("/analyze")
def analyze_text(data: ReviewText):
    analysis = TextBlob(data.text)
    return {
        'originalText': data.text,
        'polarity': analysis.sentiment.polarity,
        'subjectivity': analysis.sentiment.subjectivity
    }
