from supabase import create_client, Client
from app.config.config import settings
from upstash_redis import Redis
from google import genai


# Secondary -> service_role
supabase_secondary: Client = create_client(settings.SUPABASE_URL_2, settings.SUPABASE_SERVICE_KEY_2)


# Secondary
def get_auth_client_secondary() -> Client:
    return create_client(settings.SUPABASE_URL_2, settings.SUPABASE_KEY_2)


redis_client = Redis(
    url=settings.UPSTASH_REDIS_REST_URL,
    token=settings.UPSTASH_REDIS_REST_TOKEN
)

gemini_client = genai.Client(api_key=settings.GEMINI_API_KEY)